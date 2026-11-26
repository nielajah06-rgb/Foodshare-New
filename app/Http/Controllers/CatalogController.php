<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'Semua');
        $urutan = (string) $request->query('urutan', 'rating');
        $userLat = $request->filled('lat') ? (float) $request->query('lat') : null;
        $userLng = $request->filled('lng') ? (float) $request->query('lng') : null;

        $query = Restaurant::with(['menuItems', 'reviews'])
            ->where('is_blacklisted', false);

        if ($kategori !== 'Semua' && $kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('nama', 'like', $like)
                    ->orWhere('lokasi', 'like', $like)
                    ->orWhereHas('menuItems', fn ($mq) => $mq->where('nama', 'like', $like));
            });
        }

        $restaurants = $query->get()->map(function (Restaurant $resto) use ($userLat, $userLng) {
            $resto->distance_km = ($userLat !== null && $userLng !== null && $resto->latitude !== null && $resto->longitude !== null)
                ? $this->haversineKm($userLat, $userLng, $resto->latitude, $resto->longitude)
                : null;
            return $resto;
        });

        $restaurants = match ($urutan) {
            'tutup' => $restaurants->sortBy('jam_tutup')->values(),
            'menu' => $restaurants->sortByDesc(fn ($r) => $r->menuItems->where('stok', '>', 0)->count())->values(),
            'terdekat' => $restaurants->sortBy(fn ($r) => $r->distance_km ?? 999999)->values(),
            default => $restaurants->sortByDesc('average_rating')->values(),
        };

        $mapMarkers = $restaurants->filter(fn ($r) => $r->latitude !== null && $r->longitude !== null)->map(fn ($r) => [
            'id' => $r->id,
            'slug' => $r->slug,
            'nama' => $r->nama,
            'lokasi' => $r->lokasi,
            'kategori' => $r->kategori,
            'jam_tutup' => $r->jam_tutup,
            'lat' => $r->latitude,
            'lng' => $r->longitude,
            'rating' => $r->average_rating,
            'review_count' => $r->reviews->count(),
            'menu_count' => $r->menuItems->where('stok', '>', 0)->count(),
            'gambar' => $r->image_url,
            'distance_km' => $r->distance_km,
            'url' => route('resto.show', $r->slug),
        ])->values();

        $stats = [
            'restos' => Restaurant::where('is_blacklisted', false)->count(),
            'portions' => MenuItem::sum('stok') + Order::count(),
        ];

        return view('catalog.index', compact(
            'restaurants',
            'mapMarkers',
            'search',
            'kategori',
            'urutan',
            'userLat',
            'userLng',
            'stats'
        ));
    }

    public function show(Restaurant $restaurant): View
    {
        abort_if($restaurant->is_blacklisted, 404);

        $restaurant->load([
            'menuItems' => fn ($q) => $q->orderByDesc('stok')->orderBy('harga_diskon'),
            'reviews' => fn ($q) => $q->latest(),
        ]);

        $ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($restaurant->reviews as $rev) {
            $star = max(1, min(5, (int) $rev->rating));
            $ratingCounts[$star]++;
        }
        $totalReviews = $restaurant->reviews->count();

        return view('catalog.show', compact('restaurant', 'ratingCounts', 'totalReviews'));
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);

        return round($earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a))), 2);
    }
}
