<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\CartService;
use App\Services\StoreStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly StoreStatusService $storeStatus,
    ) {}

    public function index(): View
    {
        $items = $this->cart->items();

        return view('pages.cart.index', [
            'items' => $items,
            'subtotal' => (int) $items->sum('line_total'),
        ]);
    }

    public function store(Request $request, Menu $menu): RedirectResponse
    {
        if (! $this->storeStatus->current()->isOpen()) {
            return back(fallback: route('menu.index'))
                ->with('error', StoreStatusService::CLOSED_ORDER_MESSAGE);
        }

        if (! $menu->is_available || ! $menu->category?->is_active) {
            return back(fallback: route('menu.index'))
                ->with('error', 'Menu ini sedang tidak tersedia.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $this->cart->add($menu, (int) ($validated['quantity'] ?? 1));

        return back(fallback: route('menu.index'))
            ->withFragment('menu-'.$menu->getKey())
            ->with('status', $menu->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        if (! $menu->is_available || ! $menu->category?->is_active || ! $this->cart->has($menu)) {
            return back(fallback: route('cart.index'))
                ->with('error', 'Menu ini tidak ada di keranjang.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $this->cart->update($menu, (int) $validated['quantity']);

        return back(fallback: route('cart.index'))
            ->with('status', 'Jumlah '.$menu->name.' diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->cart->remove($menu);

        return back(fallback: route('cart.index'))
            ->with('status', $menu->name.' dihapus dari keranjang.');
    }
}
