<?php

namespace App\Services;

use App\Enums\OrderType;
use App\Models\Menu;
use App\Support\StoreProfile;
use Illuminate\Support\Collection;

final class CartService
{
    public const MIN_QUANTITY = 1;

    public const MAX_QUANTITY = 20;

    private const SESSION_KEY = 'cart.items';

    public function __construct(private readonly StoreProfile $profile) {}

    /**
     * Get the raw cart contents from the session.
     *
     * @return array<int, int>
     */
    public function rawItems(): array
    {
        $items = session()->get(self::SESSION_KEY, []);

        return is_array($items) ? $items : [];
    }

    /**
     * Get the cart lines, revalidating each menu against the database.
     *
     * @return Collection<int, array{menu: Menu, quantity: int, line_total: int}>
     */
    public function items(): Collection
    {
        $items = $this->rawItems();

        if ($items === []) {
            return collect();
        }

        $menus = Menu::query()
            ->with('category')
            ->whereKey(array_keys($items))
            ->get()
            ->keyBy(fn (Menu $menu): int => (int) $menu->getKey());

        $valid = [];
        $lines = collect();

        foreach ($items as $menuId => $quantity) {
            $menu = $menus->get((int) $menuId);

            if (! $menu instanceof Menu || ! $menu->is_available || ! $menu->category?->is_active) {
                continue;
            }

            $quantity = $this->clampQuantity((int) $quantity);
            $valid[(int) $menuId] = $quantity;

            $lines->push([
                'menu' => $menu,
                'quantity' => $quantity,
                'line_total' => $this->price($menu) * $quantity,
            ]);
        }

        if ($valid != $items) {
            $this->put($valid);

            session()->now('cart_notice', 'Beberapa menu di keranjang sudah tidak tersedia dan telah dihapus.');
        }

        return $lines;
    }

    public function add(Menu $menu, int $quantity = 1): void
    {
        $items = $this->rawItems();
        $menuId = (int) $menu->getKey();

        $items[$menuId] = $this->clampQuantity(($items[$menuId] ?? 0) + max(1, $quantity));

        $this->put($items);
    }

    public function update(Menu $menu, int $quantity): void
    {
        $items = $this->rawItems();
        $items[(int) $menu->getKey()] = $this->clampQuantity($quantity);

        $this->put($items);
    }

    public function remove(Menu $menu): void
    {
        $items = $this->rawItems();
        unset($items[(int) $menu->getKey()]);

        $this->put($items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function has(Menu $menu): bool
    {
        return array_key_exists((int) $menu->getKey(), $this->rawItems());
    }

    public function count(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('line_total');
    }

    /**
     * @return array{count: int, subtotal: int}
     */
    public function summary(): array
    {
        $items = $this->items();

        return [
            'count' => (int) $items->sum('quantity'),
            'subtotal' => (int) $items->sum('line_total'),
        ];
    }

    public function deliveryFee(): int
    {
        return max(0, $this->profile->deliveryFee);
    }

    public function total(OrderType $orderType): int
    {
        return $this->subtotal() + ($orderType->requiresAddress() ? $this->deliveryFee() : 0);
    }

    private function clampQuantity(int $quantity): int
    {
        return max(self::MIN_QUANTITY, min(self::MAX_QUANTITY, $quantity));
    }

    private function price(Menu $menu): int
    {
        return (int) round((float) $menu->price);
    }

    /**
     * @param  array<int, int>  $items
     */
    private function put(array $items): void
    {
        session()->put(self::SESSION_KEY, $items);
    }
}
