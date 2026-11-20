<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the home page.
     */
    public function __invoke(): View
    {
        $menus = Menu::query()
            ->with('category')
            ->whereHas('category', fn (Builder $query): Builder => $query->where('is_active', true))
            ->featured()
            ->ordered()
            ->limit(4)
            ->get();

        if ($menus->isEmpty()) {
            $menus = Menu::query()
                ->with('category')
                ->whereHas('category', fn (Builder $query): Builder => $query->where('is_active', true))
                ->ordered()
                ->limit(4)
                ->get();
        }

        return view('pages.home', [
            'menus' => $menus,
            'photos' => Gallery::query()
                ->active()
                ->ordered()
                ->limit(2)
                ->get(),
        ]);
    }
}
