<?php

namespace App\Services;

use App\Models\MenuItem;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'foodshare_cart';

    /**
     * Raw session map: [menu_item_id => quantity]
     *
     * @return array<int, int>
     */
    public function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function add(MenuItem $item, int $qty = 1): array
    {
        if ($item->restaurant->is_closed) {
            return ['ok' => false, 'message' => "{$item->restaurant->nama} sudah tutup. Pemesanan berakhir pukul {$item->restaurant->jam_tutup} WIB."];
        }

        $cart = $this->raw();
        $current = $cart[$item->id] ?? 0;
        $next = min($item->stok, $current + max(1, $qty));

        if ($item->stok <= 0 || $item->restaurant->is_blacklisted) {
            return ['ok' => false, 'message' => 'Menu sedang tidak tersedia atau stok habis.'];
        }
        if ($current >= $item->stok) {
            return ['ok' => false, 'message' => "Stok maksimal ({$item->stok} porsi) sudah ada di keranjang."];
        }

        $cart[$item->id] = $next;
        session([self::SESSION_KEY => $cart]);

        return ['ok' => true, 'message' => "\"{$item->nama}\" ditambahkan ke keranjang."];
    }

    public function update(int $menuItemId, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$menuItemId]);
        } else {
            $item = MenuItem::with('restaurant')->find($menuItemId);
            if (!$item || $item->stok <= 0 || $item->restaurant?->is_blacklisted) {
                unset($cart[$menuItemId]);
            } else {
                $cart[$menuItemId] = min($qty, $item->stok);
            }
        }
        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $menuItemId): void
    {
        $cart = $this->raw();
        unset($cart[$menuItemId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function removeRestaurant(int $restaurantId): void
    {
        $cart = $this->raw();
        if (empty($cart)) {
            return;
        }
        $idsToRemove = MenuItem::whereIn('id', array_keys($cart))
            ->where('restaurant_id', $restaurantId)
            ->pluck('id')
            ->all();

        foreach ($idsToRemove as $id) {
            unset($cart[$id]);
        }
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Total item quantity across all restaurants in cart.
     */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * Group cart items by restaurant so 2+ restaurants in 1 cart are cleanly separated.
     *
     * @return Collection<int, array{
     *     restaurant: \App\Models\Restaurant,
     *     items: Collection<int, array{menu: MenuItem, quantity: int, subtotal: int}>,
     *     subtotal: int
     * }>
     */
    public function groupedByRestaurant(): Collection
    {
        $cart = $this->raw();
        if (empty($cart)) {
            return collect();
        }

        $menus = MenuItem::with('restaurant')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $cleaned = [];
        $rows = [];

        foreach ($cart as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if (!$menu || !$menu->restaurant || $menu->restaurant->is_blacklisted || $menu->stok <= 0) {
                continue;
            }
            $validQty = min((int) $qty, $menu->stok);
            if ($validQty <= 0) {
                continue;
            }
            $cleaned[$menu->id] = $validQty;
            $rows[] = [
                'menu' => $menu,
                'quantity' => $validQty,
                'subtotal' => $menu->harga_diskon * $validQty,
            ];
        }

        if ($cleaned !== $cart) {
            session([self::SESSION_KEY => $cleaned]);
        }

        return collect($rows)
            ->groupBy(fn ($row) => $row['menu']->restaurant_id)
            ->map(function (Collection $groupRows) {
                $restaurant = $groupRows->first()['menu']->restaurant;
                return [
                    'restaurant' => $restaurant,
                    'items' => $groupRows->values(),
                    'subtotal' => $groupRows->sum('subtotal'),
                ];
            })
            ->values();
    }
}
