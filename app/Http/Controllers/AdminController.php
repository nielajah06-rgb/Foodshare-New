<?php

namespace App\Http\Controllers;

use App\Models\CsReport;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $tab = $request->query('tab', 'ringkasan');

        $restaurants = Restaurant::with(['menuItems', 'reviews', 'orders'])->get();
        $users = User::orderBy('id')->get();
        $orders = Order::with(['user', 'restaurant', 'items'])->latest()->get();
        $csReports = CsReport::latest()->get();

        $totalOmzet = $orders->sum('total_amount');
        $totalBiayaTambahan = $orders->sum('biaya_tambahan');
        $totalPendapatanMitra = $orders->sum(fn (Order $o) => $o->subtotal_amount);
        $voucherAktif = $orders->where('status', 'Aktif (Siap Diambil)')->count();
        $totalPembeli = $users->where('role', 'Konsumen')->count();
        $restoAktif = $restaurants->where('is_blacklisted', false)->count();
        $avgRating = Review::count() > 0 ? round((float) Review::avg('rating'), 1) : 0.0;
        $csMenunggu = $csReports->where('status', 'menunggu')->count();

        $chartOmzet = $restaurants->map(fn ($r) => [
            'nama' => $r->nama,
            'omzet' => $r->orders->sum(fn (Order $o) => $o->subtotal_amount),
        ])->sortByDesc('omzet')->values();
        $maxOmzet = max(100000, (int) $chartOmzet->max('omzet'));

        // Optional filters for users and transactions
        $userSearch = strtolower(trim((string) $request->query('uq', '')));
        $userRole = (string) $request->query('urole', 'Semua');
        $filteredUsers = $users->filter(function ($u) use ($userSearch, $userRole) {
            if ($userRole !== 'Semua' && $u->role !== $userRole) {
                return false;
            }
            if ($userSearch !== '') {
                return str_contains(strtolower($u->name), $userSearch)
                    || str_contains(strtolower($u->username), $userSearch);
            }
            return true;
        });

        $trxSearch = strtolower(trim((string) $request->query('tq', '')));
        $trxStatus = (string) $request->query('tstatus', 'Semua');
        $filteredOrders = $orders->filter(function ($o) use ($trxSearch, $trxStatus) {
            if ($trxStatus !== 'Semua' && !str_contains($o->status, $trxStatus)) {
                return false;
            }
            if ($trxSearch !== '') {
                return str_contains(strtolower($o->voucher_code), $trxSearch)
                    || str_contains(strtolower($o->user->name ?? ''), $trxSearch)
                    || str_contains(strtolower($o->restaurant->nama ?? ''), $trxSearch);
            }
            return true;
        });

        return view('admin.dashboard', compact(
            'tab',
            'restaurants',
            'filteredUsers',
            'filteredOrders',
            'orders',
            'csReports',
            'totalOmzet',
            'totalBiayaTambahan',
            'totalPendapatanMitra',
            'voucherAktif',
            'totalPembeli',
            'restoAktif',
            'avgRating',
            'csMenunggu',
            'chartOmzet',
            'maxOmzet',
            'userSearch',
            'userRole',
            'trxSearch',
            'trxStatus'
        ));
    }

    public function deleteUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($user->restaurant) {
            $user->restaurant->delete();
        }
        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'pengguna'])
            ->with('success', "Akun {$user->username} berhasil dihapus.");
    }

    public function toggleBlacklist(Restaurant $restaurant): RedirectResponse
    {
        $restaurant->update(['is_blacklisted' => !$restaurant->is_blacklisted]);
        $status = $restaurant->is_blacklisted ? 'diblokir' : 'diaktifkan kembali';

        return redirect()->route('admin.dashboard', ['tab' => 'restoran'])
            ->with('success', "{$restaurant->nama} berhasil {$status}.");
    }

    public function deleteReview(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'restoran'])
            ->with('success', 'Ulasan berhasil dihapus.');
    }

    public function toggleCs(CsReport $report): RedirectResponse
    {
        $report->update([
            'status' => $report->status === 'selesai' ? 'menunggu' : 'selesai',
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'cs'])
            ->with('success', 'Status laporan CS diperbarui.');
    }

    public function deleteCs(CsReport $report): RedirectResponse
    {
        $report->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'cs'])
            ->with('success', 'Laporan CS dihapus.');
    }
}
