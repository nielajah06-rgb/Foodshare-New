<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, QrCodeService $qr): View
    {
        $orders = Order::with(['restaurant', 'items', 'review', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $orders->each(function (Order $order) use ($qr) {
            $order->qr_svg = $qr->svg($order->voucher_code, 160);
        });

        $groupedOrders = $orders->groupBy('checkout_group_id');

        return view('orders.index', compact('groupedOrders'));
    }

    public function qrSvg(Order $order, Request $request, QrCodeService $qr): Response
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $svg = $qr->svg($order->voucher_code, 260);
        $headers = ['Content-Type' => 'image/svg+xml'];

        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = 'attachment; filename="qr-' . $order->voucher_code . '.svg"';
        }

        return response($svg, 200, $headers);
    }

    public function storeReview(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        abort_if($order->user_id !== $user->id, 403);

        if (!$order->isCompleted()) {
            return back()->with('error', 'Ulasan hanya dapat dikirim setelah pesanan selesai diverifikasi oleh restoran.');
        }

        if ($order->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'teks' => ['required', 'string', 'min:3', 'max:600'],
        ], [
            'rating.required' => 'Pilih rating bintang 1-5.',
            'teks.required' => 'Tuliskan ulasan singkat Anda.',
            'teks.min' => 'Ulasan minimal 3 karakter.',
        ]);

        Review::create([
            'restaurant_id' => $order->restaurant_id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'nama_pengulas' => $user->name,
            'rating' => (int) $validated['rating'],
            'teks' => trim($validated['teks']),
        ]);

        return back()->with('success', "Terima kasih! Ulasan bintang {$validated['rating']} untuk {$order->restaurant->nama} berhasil dikirim.");
    }
}
