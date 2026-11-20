<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSeeText('Disallow: /admin')
            ->assertSeeText('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_sitemap_lists_public_pages_and_active_menus(): void
    {
        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
            ->assertSee('<urlset', false)
            ->assertSee(route('home'), false)
            ->assertSee(route('menu.index'), false)
            ->assertSee(route('gallery'), false)
            ->assertSee(route('info'), false)
            ->assertSee(route('menu.show', $menu), false)
            ->assertDontSee(route('admin.dashboard'), false);
    }

    public function test_sitemap_omits_menus_from_inactive_categories(): void
    {
        $category = Category::query()->where('slug', 'camilan')->firstOrFail();
        $category->update(['is_active' => false]);

        $menu = Menu::query()->where('slug', 'pisang-goreng')->firstOrFail();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee(route('menu.show', $menu), false);
    }

    public function test_public_pages_expose_open_graph_and_canonical_metadata(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false)
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:locale" content="id_ID">', false)
            ->assertSee('<meta name="twitter:card"', false)
            ->assertSee('<script type="application/ld+json">', false)
            ->assertSee('CafeOrCoffeeShop', false)
            ->assertSee('PQ24+V39', false);
    }

    public function test_menu_detail_uses_article_open_graph_type(): void
    {
        $menu = Menu::query()->where('slug', 'kopi-susu-warkop-kali')->firstOrFail();

        $this->get(route('menu.show', $menu))
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:title" content="'.$menu->name.' — '.config('app.name').'">', false);
    }

    public function test_missing_pages_are_not_indexed(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertDontSee('<link rel="canonical"', false);
    }
}
