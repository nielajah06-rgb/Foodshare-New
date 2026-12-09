<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LocalTestingRestaurantSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function (): void {
            $owner = User::firstOrCreate(['username' => 'restotest'], [
                'name' => 'Owner Kedai Testing Malam',
                'role' => 'Restoran',
                'password' => Hash::make('test123'),
            ]);

            $restaurant = Restaurant::firstOrCreate(['slug' => 'kedai-testing-malam'], [
                'user_id' => $owner->id,
                'nama' => 'Kedai Testing Malam',
                'lokasi' => 'Gading Serpong, Tangerang (Toko Testing Lokal)',
                'latitude' => -6.257560,
                'longitude' => 106.616374,
                'kategori' => 'Makanan Berat',
                'jam_buka' => '12:00',
                'jam_tutup' => '03:00',
                'is_blacklisted' => false,
                'gambar' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop',
            ]);

            foreach (['Nasi Ayam Testing' => 20000, 'Rice Bowl Testing' => 25000] as $name => $price) {
                $restaurant->menuItems()->firstOrCreate(['nama' => $name], [
                    'harga_asli' => $price * 2,
                    'harga_diskon' => $price,
                    'stok' => 50,
                    'tanggal' => now()->toDateString(),
                    'jam_masak' => '18:00',
                    'kelayakan' => 'Menu percobaan untuk pengujian lokal.',
                    'gambar' => $restaurant->gambar,
                ]);
            }
        });
    }
}
