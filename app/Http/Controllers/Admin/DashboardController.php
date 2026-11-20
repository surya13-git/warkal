<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\User;
use App\Services\StoreStatusService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function __invoke(StoreStatusService $storeStatus): View
    {
        return view('admin.dashboard', [
            'storeStatus' => $storeStatus->current(),
            'stats' => [
                'menus' => Menu::query()->count(),
                'categories' => Category::query()->count(),
                'galleries' => Gallery::query()->count(),
                'admins' => User::query()
                    ->where('role', User::ROLE_ADMIN)
                    ->where('is_active', true)
                    ->count(),
            ],
            'recentMenus' => Menu::query()
                ->with('category')
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
