<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\SiteSetting;
use App\Services\StoreStatusService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->travelTo(CarbonImmutable::parse('2026-11-20 10:00:00', 'Asia/Jakarta'));

        SiteSetting::put(SiteSetting::WHATSAPP, '0812-3456-7890');
        SiteSetting::put(SiteSetting::DELIVERY_FEE, '5000');
    }

    public function test_checkout_page_shows_items_delivery_fee_and_total(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 2);

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali')
            ->assertSeeText('Rp 36.000')
            ->assertSeeText('Rp 5.000')
            ->assertSeeText('Rp 41.000')
            ->assertSeeText('Antar')
            ->assertSeeText('Ambil di kedai');
    }

    public function test_delivery_checkout_builds_a_whatsapp_order_and_clears_the_cart(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 2);

        $this->post(route('checkout.store'), [
            'order_type' => 'delivery',
            'customer_name' => 'Budi',
            'customer_phone' => '08123456789',
            'address' => 'Jl. Raya Majenang No. 10',
            'notes' => 'Kopi tanpa gula',
        ])
            ->assertRedirect(route('checkout.success'))
            ->assertSessionHas('checkout.last_order', function (array $order): bool {
                return $order['total'] === 41000
                    && $order['delivery_fee'] === 5000
                    && str_contains($order['message'], 'Kopi Susu Warkop Kali x2')
                    && str_contains($order['message'], 'Ongkir: Rp 5.000')
                    && str_contains($order['message'], 'Total: Rp 41.000')
                    && str_contains($order['message'], 'Pembayaran: COD (bayar saat pesanan diantar)')
                    && str_contains($order['message'], 'Alamat: Jl. Raya Majenang No. 10')
                    && str_contains($order['whatsapp_url'], 'https://wa.me/6281234567890?text=');
            })
            ->assertSessionMissing('cart.items');

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSeeText('Pesanan siap dikirim')
            ->assertSeeText('Budi')
            ->assertSeeText('Jl. Raya Majenang No. 10')
            ->assertSeeText('Rp 41.000')
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSeeText('Pesanan baru terkirim setelah kamu menekan tombol WhatsApp');
    }

    public function test_pickup_checkout_does_not_add_the_delivery_fee(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 1);

        $this->post(route('checkout.store'), [
            'order_type' => 'pickup',
            'customer_name' => 'Sari',
            'address' => 'Alamat ini tidak dipakai',
        ])
            ->assertRedirect(route('checkout.success'))
            ->assertSessionHas('checkout.last_order', function (array $order): bool {
                return $order['total'] === 18000
                    && $order['delivery_fee'] === 0
                    && ! str_contains($order['message'], 'Ongkir')
                    && str_contains($order['message'], 'Tipe pesanan: Ambil di kedai')
                    && str_contains($order['message'], 'Pembayaran: COD (bayar di kedai)');
            });

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSeeText('Rp 18.000')
            ->assertDontSeeText('Ongkir');
    }

    public function test_delivery_requires_an_address(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 1);

        $this->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'order_type' => 'delivery',
                'customer_name' => 'Budi',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('address')
            ->assertSessionMissing('checkout.last_order');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali');
    }

    public function test_checkout_is_rejected_when_the_store_is_closed(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 1);

        SiteSetting::put(SiteSetting::IS_TEMPORARILY_CLOSED, '1');
        SiteSetting::put(SiteSetting::CLOSED_NOTE, 'Libur');

        $this->get(route('checkout.create'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', StoreStatusService::CLOSED_ORDER_MESSAGE);

        $this->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'order_type' => 'pickup',
                'customer_name' => 'Budi',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHas('error', StoreStatusService::CLOSED_ORDER_MESSAGE)
            ->assertSessionMissing('checkout.last_order');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali');
    }

    public function test_checkout_redirects_to_the_cart_when_it_is_empty(): void
    {
        $this->get(route('checkout.create'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Keranjang masih kosong.');

        $this->post(route('checkout.store'), [
            'order_type' => 'pickup',
            'customer_name' => 'Budi',
        ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Keranjang masih kosong.');
    }

    public function test_checkout_is_unavailable_without_a_configured_whatsapp_number(): void
    {
        SiteSetting::put(SiteSetting::WHATSAPP, null);

        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 1);

        $this->get(route('checkout.create'))
            ->assertRedirect(route('info'))
            ->assertSessionHas('error');

        $this->post(route('checkout.store'), [
            'order_type' => 'pickup',
            'customer_name' => 'Budi',
        ])
            ->assertRedirect(route('info'))
            ->assertSessionHas('error');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali');
    }

    public function test_free_delivery_is_shown_as_gratis(): void
    {
        SiteSetting::put(SiteSetting::DELIVERY_FEE, '0');

        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->addToCart($menu, 1);

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSeeText('Gratis');

        $this->post(route('checkout.store'), [
            'order_type' => 'delivery',
            'customer_name' => 'Budi',
            'address' => 'Majenang',
        ])->assertRedirect(route('checkout.success'));

        $this->get(route('checkout.success'))
            ->assertOk()
            ->assertSeeText('Gratis')
            ->assertSeeText('Rp 18.000');
    }

    public function test_success_page_redirects_when_there_is_no_order(): void
    {
        $this->get(route('checkout.success'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Belum ada pesanan untuk ditampilkan.');
    }

    private function menu(string $slug): Menu
    {
        return Menu::query()->where('slug', $slug)->firstOrFail();
    }

    private function addToCart(Menu $menu, int $quantity): void
    {
        $this->post(route('cart.store', $menu), ['quantity' => $quantity])
            ->assertSessionHasNoErrors();
    }
}
