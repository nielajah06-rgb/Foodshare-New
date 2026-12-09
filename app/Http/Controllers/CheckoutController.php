<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Services\CartService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    /**
     * Process checkout from Cart (all restaurants or 1 specific restaurant) OR Direct Buy Now.
     * IMPORTANT: Each restaurant ALWAYS creates its own Order + its own unique Voucher Code + 1 separate QR Code!
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user || $user->role !== 'Konsumen') {
            return back()->with('error', 'Silakan masuk sebagai Pembeli untuk melakukan checkout.')->with('open_modal', 'login');
        }

        $mode = $request->input('mode', 'cart'); // 'cart' | 'single_resto' | 'buy_now'
        $paymentMethods = $request->input('payment_methods', []);

        $checkoutGroupId = 'co-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5));

        try {
            $createdOrders = DB::transaction(function () use ($mode, $request, $user, $paymentMethods, $checkoutGroupId) {
                $groupsToCheckout = [];

                if ($mode === 'buy_now') {
                    $request->validate([
                        'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
                        'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
                        'payment_method' => ['nullable', 'in:QRIS,Cash'],
                    ]);

                    $menu = MenuItem::with('restaurant')
                        ->whereKey($request->input('menu_item_id'))
                        ->lockForUpdate()
                        ->firstOrFail();

                    $qty = (int) ($request->input('quantity') ?? 1);
                    $this->ensureRestaurantIsOpen($menu->restaurant);
                    if ($menu->restaurant->is_blacklisted || $menu->stok < $qty) {
                        throw new \RuntimeException("Stok \"{$menu->nama}\" tidak mencukupi.");
                    }

                    $groupsToCheckout[] = [
                        'restaurant' => $menu->restaurant,
                        'payment_method' => $request->input('payment_method', 'QRIS'),
                        'rows' => [
                            ['menu' => $menu, 'quantity' => $qty],
                        ],
                    ];
                } else {
                    $cartGroups = $this->cart->groupedByRestaurant();
                    if ($cartGroups->isEmpty()) {
                        throw new \RuntimeException('Keranjang belanja Anda kosong.');
                    }

                    if ($mode === 'single_resto') {
                        $targetRestoId = (int) $request->input('restaurant_id');
                        $cartGroups = $cartGroups->filter(fn ($g) => $g['restaurant']->id === $targetRestoId)->values();
                        if ($cartGroups->isEmpty()) {
                            throw new \RuntimeException('Restoran tidak ditemukan di keranjang.');
                        }
                    }

                    foreach ($cartGroups as $group) {
                        $resto = $group['restaurant'];
                        $rows = [];
                        foreach ($group['items'] as $row) {
                            $lockedMenu = MenuItem::with('restaurant')
                                ->whereKey($row['menu']->id)
                                ->lockForUpdate()
                                ->first();

                            if (!$lockedMenu || $lockedMenu->restaurant->is_blacklisted || $lockedMenu->stok < $row['quantity']) {
                                $name = $row['menu']->nama;
                                throw new \RuntimeException("Stok \"{$name}\" berubah atau habis. Silakan periksa keranjang.");
                            }
                            $rows[] = ['menu' => $lockedMenu, 'quantity' => $row['quantity']];
                            $this->ensureRestaurantIsOpen($lockedMenu->restaurant);
                        }

                        $method = $paymentMethods[$resto->id] ?? 'QRIS';
                        if (!in_array($method, ['QRIS', 'Cash'], true)) {
                            $method = 'QRIS';
                        }

                        $groupsToCheckout[] = [
                            'restaurant' => $resto,
                            'payment_method' => $method,
                            'rows' => $rows,
                        ];
                    }
                }

                $orders = [];

                // Create 1 separate Order & 1 unique Voucher/QR Code PER restaurant
                foreach ($groupsToCheckout as $group) {
                    $total = 0;
                    $preparedItems = [];

                    foreach ($group['rows'] as $row) {
                        /** @var MenuItem $menu */
                        $menu = $row['menu'];
                        $qty = $row['quantity'];
                        $subtotal = $menu->harga_diskon * $qty;
                        $total += $subtotal;

                        $menu->decrement('stok', $qty);

                        $preparedItems[] = [
                            'menu_item_id' => $menu->id,
                            'nama_menu' => $menu->nama,
                            'gambar' => $menu->image_url,
                            'harga_saat_beli' => $menu->harga_diskon,
                            'jumlah' => $qty,
                            'subtotal' => $subtotal,
                        ];
                    }

                    $subtotal = $total;
                    $biayaTambahan = Order::calculateBiayaTambahan($subtotal);
                    $finalTotal = $subtotal + $biayaTambahan;

                    $order = Order::create([
                        'checkout_group_id' => $checkoutGroupId,
                        'user_id' => $user->id,
                        'restaurant_id' => $group['restaurant']->id,
                        'voucher_code' => $this->generateUniqueVoucherCode(),
                        'payment_method' => $group['payment_method'],
                        'total_amount' => $finalTotal,
                        'biaya_tambahan' => $biayaTambahan,
                        'status' => 'Aktif (Siap Diambil)',
                    ]);

                    foreach ($preparedItems as $itemData) {
                        OrderItem::create(['order_id' => $order->id] + $itemData);
                    }

                    Payment::create([
                        'order_id' => $order->id,
                        'method' => $group['payment_method'],
                        'amount' => $finalTotal,
                        'status' => 'pending',
                        'transaction_ref' => 'PAY-' . strtoupper(Str::random(10)),
                        'paid_at' => null,
                    ]);

                    $orders[] = $order;
                }

                // Clear checked-out items from session cart
                if ($mode === 'cart') {
                    $this->cart->clear();
                } elseif ($mode === 'single_resto') {
                    $this->cart->removeRestaurant((int) $request->input('restaurant_id'));
                }

                return $orders;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $count = count($createdOrders);
        $msg = $count > 1
            ? "Berhasil! Pesanan dari {$count} restoran telah dipisah menjadi {$count} QR Code terpisah."
            : 'Pesanan berhasil dibuat. Lihat status pembayaran dan voucher Anda.';

        return redirect()->route('orders.success', $checkoutGroupId)->with('success', $msg);
    }

    public function success(string $checkoutGroupId, Request $request, QrCodeService $qr): View
    {
        $orders = Order::with(['restaurant', 'items', 'payment'])
            ->where('checkout_group_id', $checkoutGroupId)
            ->where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get();

        abort_if($orders->isEmpty(), 404);

        $orders->each(function (Order $order) use ($qr) {
            $order->qr_svg = $qr->svg($order->voucher_code, 180);
        });

        return view('orders.success', compact('orders', 'checkoutGroupId'));
    }

    private function ensureRestaurantIsOpen(Restaurant $restaurant): void
    {
        if ($restaurant->is_closed) {
            throw new \RuntimeException("{$restaurant->nama} sudah tutup. Pemesanan berakhir pukul {$restaurant->jam_tutup} WIB.");
        }
    }

    private function generateUniqueVoucherCode(): string
    {
        do {
            $code = 'FS-' . random_int(100000, 999999);
        } while (Order::where('voucher_code', $code)->exists());

        return $code;
    }
}
