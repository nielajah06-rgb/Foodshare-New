<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Services\MapsUrlParser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MitraController extends Controller
{
    private function currentRestaurant(Request $request): Restaurant
    {
        $resto = $request->user()->restaurant;
        abort_if(!$resto, 403, 'Akun restoran belum terhubung ke profil restoran.');

        return $resto;
    }

    public function dashboard(Request $request): View
    {
        $restaurant = $this->currentRestaurant($request);
        $restaurant->load([
            'menuItems' => fn ($q) => $q->latest(),
            'reviews' => fn ($q) => $q->latest(),
        ]);

        $orders = Order::with(['user', 'items', 'payment'])
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum(fn (Order $o) => $o->subtotal_amount);
        $totalBiayaTambahan = $orders->sum('biaya_tambahan');
        $activeOrdersCount = $orders->where('status', 'Aktif (Siap Diambil)')->count();

        return view('mitra.dashboard', compact(
            'restaurant',
            'orders',
            'totalOrders',
            'totalRevenue',
            'totalBiayaTambahan',
            'activeOrdersCount'
        ));
    }

    public function confirmCash(Request $request, Order $order): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);
        abort_if($order->restaurant_id !== $restaurant->id, 403);
        abort_if($order->payment_method !== 'Cash' || $order->isCompleted(), 422);

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $lockedOrder->payment()->updateOrCreate([], [
                'method' => 'Cash',
                'amount' => $lockedOrder->total_amount,
                'status' => 'paid',
                'transaction_ref' => $lockedOrder->payment?->transaction_ref ?? 'PAY-'.Str::upper(Str::random(10)),
                'paid_at' => $lockedOrder->payment?->paid_at ?? now(),
            ]);
        });

        return back()->with('success', 'Pembayaran Cash diterima. Verifikasi voucher pembeli untuk menyelesaikan penyerahan pesanan.');
    }

    public function verifyVoucher(Request $request): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);

        $validated = $request->validate([
            'voucher_code' => ['required', 'string', 'max:30'],
        ]);

        $code = strtoupper(trim($validated['voucher_code']));
        $order = Order::with(['user', 'items', 'restaurant'])
            ->where('voucher_code', $code)
            ->first();

        if (!$order) {
            return back()->with('voucher_error', "Kode voucher \"{$code}\" tidak ditemukan.");
        }

        if ($order->restaurant_id !== $restaurant->id) {
            return back()->with('voucher_error', "Voucher {$code} bukan milik {$restaurant->nama}, melainkan milik restoran lain ({$order->restaurant->nama}).");
        }

        if ($order->status === 'Selesai') {
            return back()->with('voucher_warning', "Voucher {$code} sudah pernah diverifikasi sebelumnya.");
        }

        if ($order->payment_method === 'Cash' && $order->payment?->status !== 'paid') {
            return back()->with('voucher_error', 'Konfirmasi penerimaan pembayaran Cash terlebih dahulu sebelum verifikasi voucher.');
        }

        $order->update([
            'status' => 'Selesai',
            'verified_at' => now(),
        ]);

        if ($order->payment && $order->payment->status !== 'paid') {
            $order->payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        return back()
            ->with('voucher_verified_id', $order->id)
            ->with('success', "Voucher {$code} berhasil diverifikasi! Serahkan pesanan ke {$order->user->name}.");
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'harga_asli' => ['required', 'integer', 'min:1000'],
            'harga_diskon' => ['required', 'integer', 'min:500', 'lte:harga_asli'],
            'stok' => ['required', 'integer', 'min:0', 'max:1000'],
            'tanggal' => ['nullable', 'date'],
            'jam_masak' => ['nullable', 'string', 'max:5'],
            'kelayakan' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'harga_diskon.lte' => 'Harga diskon tidak boleh lebih tinggi dari harga normal.',
        ]);

        $imagePath = $restaurant->gambar;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $filename);
            $imagePath = 'uploads/menu/' . $filename;
        }

        $restaurant->menuItems()->create([
            'nama' => trim($validated['nama']),
            'harga_asli' => (int) $validated['harga_asli'],
            'harga_diskon' => (int) $validated['harga_diskon'],
            'stok' => (int) $validated['stok'],
            'tanggal' => $validated['tanggal'] ?? now()->toDateString(),
            'jam_masak' => $validated['jam_masak'] ?? null,
            'kelayakan' => trim((string) ($validated['kelayakan'] ?? '')) ?: 'Layak konsumsi',
            'gambar' => $imagePath,
        ]);

        return back()->with('success', 'Menu makanan sisa berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);
        abort_if($menuItem->restaurant_id !== $restaurant->id, 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'harga_asli' => ['required', 'integer', 'min:1000'],
            'harga_diskon' => ['required', 'integer', 'min:500', 'lte:harga_asli'],
            'stok' => ['required', 'integer', 'min:0', 'max:1000'],
            'tanggal' => ['nullable', 'date'],
            'jam_masak' => ['nullable', 'string', 'max:5'],
            'kelayakan' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $menuItem->gambar;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/menu'), $filename);
            $imagePath = 'uploads/menu/' . $filename;
        }

        $menuItem->update([
            'nama' => trim($validated['nama']),
            'harga_asli' => (int) $validated['harga_asli'],
            'harga_diskon' => (int) $validated['harga_diskon'],
            'stok' => (int) $validated['stok'],
            'tanggal' => $validated['tanggal'] ?? $menuItem->tanggal,
            'jam_masak' => $validated['jam_masak'] ?? null,
            'kelayakan' => trim((string) ($validated['kelayakan'] ?? '')) ?: 'Layak konsumsi',
            'gambar' => $imagePath,
        ]);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroyMenu(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);
        abort_if($menuItem->restaurant_id !== $restaurant->id, 403);

        $menuItem->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $restaurant = $this->currentRestaurant($request);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:60'],
            'jam_tutup' => ['required', 'string', 'max:5'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'gmaps_url' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $lat = $request->filled('latitude') ? (float) $validated['latitude'] : $restaurant->latitude;
        $lng = $request->filled('longitude') ? (float) $validated['longitude'] : $restaurant->longitude;
        $gmapsClean = MapsUrlParser::cleanUrl($request->input('gmaps_url'));

        if ($gmapsClean && (!$request->filled('latitude') || !$request->filled('longitude'))) {
            $parsed = MapsUrlParser::extractCoordinates($gmapsClean);
            if ($parsed) {
                [$lat, $lng] = $parsed;
            }
        }

        $imagePath = $restaurant->gambar;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/resto'), $filename);
            $imagePath = 'uploads/resto/' . $filename;
        }

        $category = Category::firstOrCreate(
            ['nama' => $validated['kategori']],
            ['slug' => Str::slug($validated['kategori'])]
        );

        $restaurant->update([
            'category_id' => $category->id,
            'nama' => trim($validated['nama']),
            'lokasi' => trim($validated['lokasi']),
            'kategori' => $validated['kategori'],
            'jam_tutup' => $validated['jam_tutup'],
            'latitude' => $lat,
            'longitude' => $lng,
            'gmaps_url' => $gmapsClean ?: $restaurant->gmaps_url,
            'gambar' => $imagePath,
        ]);

        $request->user()->update(['name' => 'Owner ' . trim($validated['nama'])]);

        return back()->with('success', 'Profil & lokasi peta restoran berhasil diperbarui.');
    }
}
