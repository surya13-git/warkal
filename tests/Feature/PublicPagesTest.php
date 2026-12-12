<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\SiteSetting;
use App\Services\StoreStatusService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->travelTo(CarbonImmutable::parse('2026-11-20 10:00:00', 'Asia/Jakarta'));
    }

    public function test_home_page_shows_featured_menu_and_opening_status(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Menu Unggulan')
            ->assertSeeText('Kopi Susu Warkop Kali')
            ->assertSeeText('Buka — sampai 00.00');
    }

    public function test_home_page_has_an_empty_state_when_there_are_no_menus(): void
    {
        Menu::query()->delete();

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Menu sedang disiapkan.');
    }

    public function test_menu_page_lists_all_menus_and_categories(): void
    {
        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali')
            ->assertSeeText('Matcha Latte')
            ->assertSeeText('Pisang Goreng')
            ->assertSee('aria-label="Kategori menu"', false);
    }

    public function test_menu_page_can_be_filtered_by_category(): void
    {
        $this->get(route('menu.index', ['kategori' => 'camilan']))
            ->assertOk()
            ->assertSeeText('Pisang Goreng')
            ->assertSeeText('Kentang Goreng')
            ->assertDontSeeText('Americano');
    }

    public function test_menu_page_can_be_searched_by_name_and_description(): void
    {
        $this->get(route('menu.index', ['q' => 'matcha']))
            ->assertOk()
            ->assertSeeText('Matcha Latte')
            ->assertDontSeeText('Americano');
    }

    public function test_menu_page_uses_custom_pagination(): void
    {
        $category = Category::query()->firstOrFail();

        Menu::factory()->count(15)->create(['category_id' => $category->id]);

        $this->get(route('menu.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeText('Menampilkan')
            ->assertSee('aria-label="Navigasi halaman"', false)
            ->assertSeeText('Sebelumnya')
            ->assertSeeText('Berikutnya');
    }

    public function test_menu_search_shows_an_empty_state(): void
    {
        $this->get(route('menu.index', ['q' => 'tidak-ada-menu-ini']))
            ->assertOk()
            ->assertSeeText('Menu tidak ditemukan.');
    }

    public function test_menu_detail_page_shows_price_and_description(): void
    {
        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->get(route('menu.show', $menu))
            ->assertOk()
            ->assertSeeText('Kopi Susu Warkop Kali')
            ->assertSeeText('Rp 18.000')
            ->assertSeeText('Espresso, susu segar, dan gula aren.');
    }

    public function test_sold_out_menu_detail_remains_accessible(): void
    {
        $menu = Menu::query()->where('slug', 'americano')->firstOrFail();
        $menu->update(['is_available' => false]);

        $this->get(route('menu.show', $menu))
            ->assertOk()
            ->assertSeeText('Sedang habis');
    }

    public function test_menu_from_an_inactive_category_is_not_found(): void
    {
        $category = Category::query()->where('slug', 'camilan')->firstOrFail();
        $category->update(['is_active' => false]);

        $menu = Menu::query()->where('slug', 'pisang-goreng')->firstOrFail();

        $this->get(route('menu.show', $menu))->assertNotFound();
    }

    public function test_gallery_page_shows_an_empty_state_without_photos(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSeeText('Belum ada foto.');
    }

    public function test_gallery_page_lists_active_photos_only(): void
    {
        Gallery::factory()->create([
            'title' => 'Suasana bar',
            'image_path' => 'galleries/bar.webp',
            'is_active' => true,
        ]);

        Gallery::factory()->create([
            'title' => 'Foto tersembunyi',
            'image_path' => 'galleries/hidden.webp',
            'is_active' => false,
        ]);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('bar.webp', false)
            ->assertDontSee('hidden.webp', false);
    }

    public function test_info_page_shows_address_and_opening_hours(): void
    {
        $this->get(route('info'))
            ->assertOk()
            ->assertSeeText('PQ24+V39')
            ->assertSeeText('Jam buka')
            ->assertSeeText('Senin')
            ->assertSeeText('Minggu');
    }

    public function test_footer_shows_todays_hours_and_links_to_the_full_schedule(): void
    {
        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText('Hari ini 08.00–00.00')
            ->assertSeeText('Lihat jam buka lengkap')
            ->assertSee(route('info').'#jam-buka', false);
    }

    public function test_whatsapp_button_is_hidden_when_no_number_is_configured(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('wa.me');
    }

    public function test_whatsapp_button_uses_indonesian_country_code(): void
    {
        SiteSetting::put(SiteSetting::WHATSAPP, '0812-3456-7890');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_favicon_uses_the_store_mark_instead_of_the_default_laravel_icon(): void
    {
        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSee('href="'.asset('favicon.svg').'"', false)
            ->assertSee('href="'.asset('favicon.ico').'"', false)
            ->assertDontSee('href="/favicon.ico"', false);
    }

    public function test_uploaded_favicon_takes_precedence_over_the_store_mark(): void
    {
        SiteSetting::put(SiteSetting::FAVICON_PATH, 'site/favicon.webp');

        $this->get('/')
            ->assertOk()
            ->assertSee('type="image/webp"', false)
            ->assertDontSee('favicon.svg', false);
    }

    public function test_menu_page_shows_add_to_cart_buttons(): void
    {
        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSee('action="'.route('cart.store', $menu).'"', false)
            ->assertSee('aria-label="Tambah Kopi Susu Warkop Kali ke keranjang"', false);

        $this->get(route('menu.show', $menu))
            ->assertOk()
            ->assertSeeText('Tambah ke keranjang');
    }

    public function test_home_page_does_not_show_add_to_cart_buttons(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('aria-label="Tambah Kopi Susu Warkop Kali ke keranjang"', false);
    }

    public function test_cart_bar_appears_after_an_item_is_added(): void
    {
        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->post(route('cart.store', $menu), ['quantity' => 2]);

        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText('2 item')
            ->assertSeeText('Lihat keranjang')
            ->assertSeeText('Rp 36.000');

        $this->get(route('menu.show', $menu))
            ->assertOk()
            ->assertSeeText('2 item');
    }

    public function test_closed_store_shows_the_order_notice_and_blocks_cart_additions(): void
    {
        SiteSetting::put(SiteSetting::IS_TEMPORARILY_CLOSED, '1');
        SiteSetting::put(SiteSetting::CLOSED_NOTE, 'Libur');

        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText(StoreStatusService::CLOSED_ORDER_MESSAGE)
            ->assertSee('disabled', false);

        $this->from(route('menu.index'))
            ->post(route('cart.store', $menu), ['quantity' => 1])
            ->assertSessionHas('error', StoreStatusService::CLOSED_ORDER_MESSAGE);
    }

    public function test_unknown_page_uses_the_custom_not_found_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSeeText('Halaman ini tidak ada.');
    }
}
