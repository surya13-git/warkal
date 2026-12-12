<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\SiteSetting;
use App\Services\StoreStatusService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->travelTo(CarbonImmutable::parse('2026-11-20 10:00:00', 'Asia/Jakarta'));
    }

    public function test_customer_can_add_an_item_and_see_it_in_the_cart(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');

        $this->from(route('menu.index'))
            ->post(route('cart.store', $menu), ['quantity' => 2])
            ->assertRedirect(route('menu.index').'#menu-'.$menu->id)
            ->assertSessionHas('status', 'Kopi Susu Warkop Kali ditambahkan ke keranjang.');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali')
            ->assertSeeText('Rp 36.000');

        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText('2 item')
            ->assertSeeText('Lihat keranjang')
            ->assertSeeText('Rp 36.000');
    }

    public function test_customer_can_update_the_quantity_and_remove_an_item(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->post(route('cart.store', $menu), ['quantity' => 1]);

        $this->from(route('cart.index'))
            ->patch(route('cart.update', $menu), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Rp 54.000');

        $this->from(route('cart.index'))
            ->delete(route('cart.destroy', $menu))
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Keranjang masih kosong.');
    }

    public function test_quantity_is_capped_at_twenty_per_item(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');

        $this->post(route('cart.store', $menu), ['quantity' => 20]);
        $this->post(route('cart.store', $menu), ['quantity' => 5]);

        $this->assertSame([$menu->id => 20], session('cart.items'));

        $this->post(route('cart.store', $menu), ['quantity' => 21])
            ->assertSessionHasErrors('quantity');
    }

    public function test_sold_out_menu_cannot_be_added_to_the_cart(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $menu->update(['is_available' => false]);

        $this->from(route('menu.index'))
            ->post(route('cart.store', $menu), ['quantity' => 1])
            ->assertRedirect(route('menu.index'))
            ->assertSessionHas('error', 'Menu ini sedang tidak tersedia.');

        $this->assertNull(session('cart.items'));
    }

    public function test_menu_from_an_inactive_category_cannot_be_added_to_the_cart(): void
    {
        $category = Category::query()->where('slug', 'kopi')->firstOrFail();
        $category->update(['is_active' => false]);

        $menu = $this->menu('kopi-susu-warkop-kali');

        $this->from(route('menu.index'))
            ->post(route('cart.store', $menu), ['quantity' => 1])
            ->assertSessionHas('error', 'Menu ini sedang tidak tersedia.');

        $this->assertNull(session('cart.items'));
    }

    public function test_items_cannot_be_added_while_the_store_is_closed(): void
    {
        SiteSetting::put(SiteSetting::IS_TEMPORARILY_CLOSED, '1');
        SiteSetting::put(SiteSetting::CLOSED_NOTE, 'Libur');

        $menu = $this->menu('kopi-susu-warkop-kali');

        $this->from(route('menu.index'))
            ->post(route('cart.store', $menu), ['quantity' => 1])
            ->assertSessionHas('error', StoreStatusService::CLOSED_ORDER_MESSAGE);

        $this->assertNull(session('cart.items'));
    }

    public function test_unavailable_items_are_removed_from_the_cart_automatically(): void
    {
        $menu = $this->menu('kopi-susu-warkop-kali');
        $this->post(route('cart.store', $menu), ['quantity' => 1]);

        $menu->update(['is_available' => false]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSeeText('Keranjang masih kosong.')
            ->assertSeeText('Beberapa menu di keranjang sudah tidak tersedia dan telah dihapus.');
    }

    private function menu(string $slug): Menu
    {
        return Menu::query()->where('slug', $slug)->firstOrFail();
    }
}
