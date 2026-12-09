<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index(): View
    {
        $groups = $this->cart->groupedByRestaurant()->map(function (array $group): array {
            $biayaTambahan = Order::calculateBiayaTambahan((int) $group['subtotal']);
            $group['biaya_tambahan'] = $biayaTambahan;
            $group['total_with_fee'] = (int) $group['subtotal'] + $biayaTambahan;

            return $group;
        });

        $grandSubtotal = $groups->sum('subtotal');
        $grandBiayaTambahan = $groups->sum('biaya_tambahan');
        $grandTotal = $grandSubtotal + $grandBiayaTambahan;

        return view('cart.index', compact('groups', 'grandSubtotal', 'grandBiayaTambahan', 'grandTotal'));
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        if ($user && $user->role !== 'Konsumen') {
            $msg = 'Hanya akun Pembeli yang dapat menambahkan ke keranjang.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 403)
                : back()->with('error', $msg);
        }

        $validated = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $item = MenuItem::with('restaurant')->findOrFail($validated['menu_item_id']);
        $result = $this->cart->add($item, (int) ($validated['quantity'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'cart_count' => $this->cart->count(),
            ], $result['ok'] ? 200 : 422);
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($menuItem->id, (int) $validated['quantity']);

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(MenuItem $menuItem): RedirectResponse
    {
        $this->cart->remove($menuItem->id);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
