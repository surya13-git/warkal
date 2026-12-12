<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Services\CartService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    /**
     * Show the menu with optional search and category filter.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->get();

        $search = trim((string) $request->query('q'));
        $activeCategory = $categories->firstWhere('slug', $request->query('kategori'));

        $menus = Menu::query()
            ->with('category')
            ->whereHas('category', fn (Builder $query): Builder => $query->where('categories.is_active', true))
            ->when($activeCategory, fn (Builder $query): Builder => $query->where('menus.category_id', $activeCategory->id))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('menus.name', 'like', $term)
                        ->orWhere('menus.short_description', 'like', $term)
                        ->orWhere('menus.description', 'like', $term);
                });
            })
            ->orderedByCategory()
            ->paginate(12)
            ->withQueryString();

        $cartSummary = $this->cart->summary();

        return view('pages.menu.index', [
            'categories' => $categories,
            'menus' => $menus,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'cartCount' => $cartSummary['count'],
            'cartSubtotal' => $cartSummary['subtotal'],
        ]);
    }

    /**
     * Show a single menu item.
     */
    public function show(Menu $menu): View
    {
        abort_unless($menu->category?->is_active, 404);

        $related = Menu::query()
            ->with('category')
            ->where('category_id', $menu->category_id)
            ->whereKeyNot($menu->getKey())
            ->whereHas('category', fn (Builder $query): Builder => $query->where('categories.is_active', true))
            ->ordered()
            ->limit(3)
            ->get();

        $cartSummary = $this->cart->summary();

        return view('pages.menu.show', [
            'menu' => $menu,
            'related' => $related,
            'cartCount' => $cartSummary['count'],
            'cartSubtotal' => $cartSummary['subtotal'],
        ]);
    }
}
