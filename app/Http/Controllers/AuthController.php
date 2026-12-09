<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\MapsUrlParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = strtolower(trim($credentials['username']));
        $user = User::where('username', $username)->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            $message = 'Username atau password salah.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message)->with('open_modal', 'login');
        }

        if ($user->role === 'Admin') {
            $message = 'Admin wajib masuk melalui Portal Admin khusus.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return back()->with('error', $message)->with('open_modal', 'login');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->role === 'Restoran') {
            $message = "Selamat datang kembali, {$user->name}!";
            $targetUrl = route('mitra.dashboard');
        } else {
            $message = "Selamat datang, {$user->name}!";
            $targetUrl = redirect()->intended(route('home'))->getTargetUrl();
        }

        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);

            return response()->json([
                'message' => $message,
                'redirect' => $targetUrl,
            ]);
        }

        return redirect()->to($targetUrl)->with('success', $message);
    }

    public function register(Request $request): RedirectResponse
    {
        $role = in_array($request->input('role'), ['Konsumen', 'Restoran'], true)
            ? $request->input('role')
            : 'Konsumen';

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:3'],
        ];

        if ($role === 'Restoran') {
            $rules += [
                'resto_nama' => ['required', 'string', 'max:150'],
                'resto_lokasi' => ['required', 'string', 'max:255'],
                'resto_kategori' => ['required', 'string', 'max:60'],
                'resto_jam_tutup' => ['required', 'string', 'max:5'],
                'resto_latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'resto_longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'resto_gmaps' => ['nullable', 'string', 'max:1000'],
                'resto_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ];
        }

        $validated = $request->validate($rules, [
            'username.unique' => 'Username sudah terpakai.',
            'resto_foto.max' => 'Ukuran foto restoran maksimal 2 MB.',
        ]);

        $photoPath = null;
        if ($role === 'Restoran' && $request->hasFile('resto_foto')) {
            $file = $request->file('resto_foto');
            $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/resto'), $filename);
            $photoPath = 'uploads/resto/' . $filename;
        }

        $user = DB::transaction(function () use ($validated, $role, $photoPath, $request) {
            $user = User::create([
                'name' => trim($validated['name']),
                'username' => strtolower(trim($validated['username'])),
                'role' => $role,
                'password' => Hash::make($validated['password']),
            ]);

            if ($role === 'Restoran') {
                $lat = $request->filled('resto_latitude') ? (float) $request->input('resto_latitude') : null;
                $lng = $request->filled('resto_longitude') ? (float) $request->input('resto_longitude') : null;
                $gmapsClean = MapsUrlParser::cleanUrl($request->input('resto_gmaps'));

                if (($lat === null || $lng === null) && $gmapsClean) {
                    $parsed = MapsUrlParser::extractCoordinates($gmapsClean);
                    if ($parsed) {
                        [$lat, $lng] = $parsed;
                    }
                }

                // Default near Gading Serpong if owner did not pin yet
                $lat ??= -6.257560;
                $lng ??= 106.616374;

                $baseSlug = Str::slug($validated['resto_nama']) ?: 'resto';
                $slug = $baseSlug;
                $counter = 1;
                while (Restaurant::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . (++$counter);
                }

                $category = Category::firstOrCreate(
                    ['nama' => $validated['resto_kategori']],
                    ['slug' => Str::slug($validated['resto_kategori'])]
                );

                Restaurant::create([
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'slug' => $slug,
                    'nama' => trim($validated['resto_nama']),
                    'lokasi' => trim($validated['resto_lokasi']),
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'gmaps_url' => $gmapsClean,
                    'kategori' => $validated['resto_kategori'],
                    'jam_tutup' => $validated['resto_jam_tutup'],
                    'gambar' => $photoPath ?? 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&auto=format&fit=crop',
                ]);
            }

            return $user;
        });

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect($role === 'Restoran' ? route('mitra.dashboard') : route('home'))
            ->with('success', 'Akun berhasil dibuat! Selamat datang di FoodShare.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar.');
    }

    public function adminLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        $key = 'admin-login:' . $request->ip();
        $retryAfter = RateLimiter::tooManyAttempts($key, 5)
            ? RateLimiter::availableIn($key)
            : 0;

        return view('admin.login', compact('retryAfter'));
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $key = 'admin-login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "Terlalu banyak percobaan gagal. Coba lagi dalam {$seconds} detik.");
        }

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', strtolower(trim($credentials['username'])))
            ->where('role', 'Admin')
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($key, 30);
            $remaining = RateLimiter::retriesLeft($key, 5);
            return back()->with('error', "Kredensial Admin salah! Sisa percobaan: {$remaining}");
        }

        RateLimiter::clear($key);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', "Selamat datang, Admin {$user->name}!");
    }
}
