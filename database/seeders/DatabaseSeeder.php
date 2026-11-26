<?php

namespace Database\Seeders;

use App\Models\CsReport;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Sistem Pengawas Utama',
            'username' => 'admin',
            'email' => 'admin@foodshare.id',
            'role' => 'Admin',
            'password' => Hash::make('123'),
        ]);

        $niel = User::create([
            'name' => 'Kak Niel',
            'username' => 'niel',
            'email' => 'niel@foodshare.id',
            'role' => 'Konsumen',
            'password' => Hash::make('123'),
        ]);

        $siti = User::create([
            'name' => 'Siti Rahma',
            'username' => 'siti',
            'email' => 'siti@foodshare.id',
            'role' => 'Konsumen',
            'password' => Hash::make('123'),
        ]);

        $owner1 = User::create([
            'name' => 'Owner ORU Indonesia',
            'username' => 'resto1',
            'email' => 'oru@foodshare.id',
            'role' => 'Restoran',
            'password' => Hash::make('123'),
        ]);

        $owner2 = User::create([
            'name' => "Owner Daniel's Coffee",
            'username' => 'resto2',
            'email' => 'daniel@foodshare.id',
            'role' => 'Restoran',
            'password' => Hash::make('123'),
        ]);

        $owner3 = User::create([
            'name' => 'Owner Ferdi Bento',
            'username' => 'resto3',
            'email' => 'ferdi@foodshare.id',
            'role' => 'Restoran',
            'password' => Hash::make('123'),
        ]);

        $owner4 = User::create([
            'name' => 'Owner Warung Nusantara',
            'username' => 'resto4',
            'email' => 'nusantara@foodshare.id',
            'role' => 'Restoran',
            'password' => Hash::make('123'),
        ]);

        $resto1 = Restaurant::create([
            'user_id' => $owner1->id,
            'slug' => 'oru-indonesia',
            'nama' => 'ORU Indonesia',
            'lokasi' => 'Scientia Square Park, Gading Serpong',
            'latitude' => -6.257560,
            'longitude' => 106.616374,
            'kategori' => 'Roti & Kue',
            'jam_tutup' => '21:30',
            'is_blacklisted' => false,
            'gambar' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&auto=format&fit=crop',
        ]);

        $resto2 = Restaurant::create([
            'user_id' => $owner2->id,
            'slug' => 'daniels-coffee-eatery',
            'nama' => "Daniel's Coffee & Eatery",
            'lokasi' => 'Summarecon Mall Serpong, Tangerang',
            'latitude' => -6.240818,
            'longitude' => 106.628500,
            'kategori' => 'Minuman/Dessert',
            'jam_tutup' => '22:00',
            'is_blacklisted' => false,
            'gambar' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800&auto=format&fit=crop',
        ]);

        $resto3 = Restaurant::create([
            'user_id' => $owner3->id,
            'slug' => 'ferdi-bento-express',
            'nama' => 'Ferdi Bento Express',
            'lokasi' => 'Eastvara BSD City, Pagedangan',
            'latitude' => -6.294475,
            'longitude' => 106.634200,
            'kategori' => 'Makanan Berat',
            'jam_tutup' => '21:00',
            'is_blacklisted' => false,
            'gambar' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop',
        ]);

        $resto4 = Restaurant::create([
            'user_id' => $owner4->id,
            'slug' => 'warung-nusantara-umn',
            'nama' => 'Warung Nusantara UMN',
            'lokasi' => 'Jl. Boulevard Gading Serpong No. 18',
            'latitude' => -6.256400,
            'longitude' => 106.618900,
            'kategori' => 'Makanan Berat',
            'jam_tutup' => '20:30',
            'is_blacklisted' => false,
            'gambar' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&auto=format&fit=crop',
        ]);

        $today = now()->toDateString();

        $m1 = MenuItem::create([
            'restaurant_id' => $resto1->id,
            'nama' => 'Paket Roti Artisan Sisa Hari Ini',
            'harga_asli' => 60000,
            'harga_diskon' => 28000,
            'stok' => 5,
            'tanggal' => $today,
            'jam_masak' => '14:00',
            'kelayakan' => 'Masih lembut & wangi mentega, dikemas higienis',
            'gambar' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&auto=format&fit=crop',
        ]);

        MenuItem::create([
            'restaurant_id' => $resto1->id,
            'nama' => 'Croissant & Danish Box (Isi 4)',
            'harga_asli' => 88000,
            'harga_diskon' => 39000,
            'stok' => 3,
            'tanggal' => $today,
            'jam_masak' => '15:30',
            'kelayakan' => 'Renyah di luar, cocok untuk sarapan besok',
            'gambar' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=800&auto=format&fit=crop',
        ]);

        $m2 = MenuItem::create([
            'restaurant_id' => $resto2->id,
            'nama' => 'Kopi Susu Gula Aren 1 Liter + Pastry',
            'harga_asli' => 85000,
            'harga_diskon' => 38000,
            'stok' => 4,
            'tanggal' => $today,
            'jam_masak' => '16:00',
            'kelayakan' => 'Disimpan dalam chiller dingin 4°C dan tersegel',
            'gambar' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=800&auto=format&fit=crop',
        ]);

        MenuItem::create([
            'restaurant_id' => $resto2->id,
            'nama' => 'Matcha Basque Cheesecake Slice',
            'harga_asli' => 52000,
            'harga_diskon' => 24000,
            'stok' => 2,
            'tanggal' => $today,
            'jam_masak' => '13:00',
            'kelayakan' => 'Fresh display cake, disimpan di showcase dingin',
            'gambar' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=800&auto=format&fit=crop',
        ]);

        $m3 = MenuItem::create([
            'restaurant_id' => $resto3->id,
            'nama' => 'Rice Bowl Chicken Katsu Teriyaki',
            'harga_asli' => 50000,
            'harga_diskon' => 22000,
            'stok' => 6,
            'tanggal' => $today,
            'jam_masak' => '18:30',
            'kelayakan' => 'Hangat di etalase penghangat, aman disantap malam ini',
            'gambar' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop',
        ]);

        MenuItem::create([
            'restaurant_id' => $resto3->id,
            'nama' => 'Beef Yakiniku Bento Set',
            'harga_asli' => 68000,
            'harga_diskon' => 31000,
            'stok' => 1,
            'tanggal' => $today,
            'jam_masak' => '18:00',
            'kelayakan' => 'Porsi lengkap dengan salad & saus spesial',
            'gambar' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&auto=format&fit=crop',
        ]);

        MenuItem::create([
            'restaurant_id' => $resto4->id,
            'nama' => 'Nasi Ayam Bakar Madu + Lalapan',
            'harga_asli' => 42000,
            'harga_diskon' => 19000,
            'stok' => 5,
            'tanggal' => $today,
            'jam_masak' => '17:30',
            'kelayakan' => 'Masakan sore hari, masih hangat dan baru dibakar',
            'gambar' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=800&auto=format&fit=crop',
        ]);

        // Seed initial reviews
        Review::create([
            'restaurant_id' => $resto1->id,
            'user_id' => $siti->id,
            'nama_pengulas' => 'Xavier',
            'rating' => 5,
            'teks' => 'Rotinya masih empuk dan wangi mentega meskipun diambil jam 9 malam. Sangat hemat!',
        ]);
        Review::create([
            'restaurant_id' => $resto1->id,
            'user_id' => $niel->id,
            'nama_pengulas' => 'Kak Niel',
            'rating' => 5,
            'teks' => 'Croissant box-nya worth it banget, masih renyah pas dipanasin pagi hari.',
        ]);
        Review::create([
            'restaurant_id' => $resto2->id,
            'user_id' => $siti->id,
            'nama_pengulas' => 'Jose',
            'rating' => 5,
            'teks' => 'Kopinya segar dan cocok buat stok kulkas besok pagi.',
        ]);
        Review::create([
            'restaurant_id' => $resto3->id,
            'user_id' => $siti->id,
            'nama_pengulas' => 'Dewi',
            'rating' => 4,
            'teks' => 'Porsi kenyang dan katsunya masih garing gurih.',
        ]);

        // Seed 1 completed order awaiting review for Kak Niel (so review feature can be tested immediately!)
        $orderCompleted = Order::create([
            'checkout_group_id' => 'co-demo-001',
            'user_id' => $niel->id,
            'restaurant_id' => $resto3->id,
            'voucher_code' => 'FS-881204',
            'payment_method' => 'QRIS',
            'total_amount' => 22000,
            'status' => 'Selesai',
            'verified_at' => now()->subHours(2),
        ]);
        OrderItem::create([
            'order_id' => $orderCompleted->id,
            'menu_item_id' => $m3->id,
            'nama_menu' => $m3->nama,
            'gambar' => $m3->gambar,
            'harga_saat_beli' => 22000,
            'jumlah' => 1,
            'subtotal' => 22000,
        ]);

        // Seed 1 multi-resto split order example (2 restos from 1 checkout -> 2 separate QR codes)
        $orderSplit1 = Order::create([
            'checkout_group_id' => 'co-demo-split',
            'user_id' => $niel->id,
            'restaurant_id' => $resto1->id,
            'voucher_code' => 'FS-441092',
            'payment_method' => 'QRIS',
            'total_amount' => 28000,
            'status' => 'Aktif (Siap Diambil)',
        ]);
        OrderItem::create([
            'order_id' => $orderSplit1->id,
            'menu_item_id' => $m1->id,
            'nama_menu' => $m1->nama,
            'gambar' => $m1->gambar,
            'harga_saat_beli' => 28000,
            'jumlah' => 1,
            'subtotal' => 28000,
        ]);

        $orderSplit2 = Order::create([
            'checkout_group_id' => 'co-demo-split',
            'user_id' => $niel->id,
            'restaurant_id' => $resto2->id,
            'voucher_code' => 'FS-772315',
            'payment_method' => 'Cash',
            'total_amount' => 38000,
            'status' => 'Aktif (Siap Diambil)',
        ]);
        OrderItem::create([
            'order_id' => $orderSplit2->id,
            'menu_item_id' => $m2->id,
            'nama_menu' => $m2->nama,
            'gambar' => $m2->gambar,
            'harga_saat_beli' => 38000,
            'jumlah' => 1,
            'subtotal' => 38000,
        ]);

        CsReport::create([
            'user_id' => $siti->id,
            'pengirim' => 'Siti Rahma',
            'pesan' => 'Tolong pastikan semua mitra mencantumkan jam masak terbaru pada setiap menu sisa.',
            'status' => 'menunggu',
        ]);
    }
}
