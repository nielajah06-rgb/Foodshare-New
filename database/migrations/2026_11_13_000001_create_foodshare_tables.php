<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('nama');
            $table->string('lokasi');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('gmaps_url')->nullable();
            $table->string('kategori')->default('Makanan Berat');
            $table->string('jam_tutup', 5)->default('22:00');
            $table->boolean('is_blacklisted')->default(false);
            $table->text('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->unsignedInteger('harga_asli');
            $table->unsignedInteger('harga_diskon');
            $table->unsignedInteger('stok')->default(0);
            $table->date('tanggal')->nullable();
            $table->string('jam_masak', 5)->nullable();
            $table->string('kelayakan')->default('Layak konsumsi');
            $table->text('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('checkout_group_id')->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('voucher_code')->unique();
            $table->string('payment_method')->default('QRIS');
            $table->unsignedInteger('total_amount');
            $table->string('status')->default('Aktif (Siap Diambil)');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_menu');
            $table->text('gambar')->nullable();
            $table->unsignedInteger('harga_saat_beli');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nama_pengulas');
            $table->unsignedTinyInteger('rating');
            $table->text('teks');
            $table->timestamps();
        });

        Schema::create('cs_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('pengirim');
            $table->text('pesan');
            $table->string('status')->default('menunggu');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cs_reports');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('restaurants');
    }
};
