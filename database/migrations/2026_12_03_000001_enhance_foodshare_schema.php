<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        $defaultCategories = [
            'Makanan Berat',
            'Roti & Kue',
            'Minuman/Dessert',
        ];

        $now = now();
        foreach ($defaultCategories as $nama) {
            DB::table('categories')->insertOrIgnore([
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
        });

        Schema::table('restaurants', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('user_id')->constrained('categories')->nullOnDelete();
            $table->string('phone', 20)->nullable()->after('lokasi');
            $table->text('description')->nullable()->after('kategori');
            $table->boolean('is_verified')->default(true)->after('is_blacklisted');
        });

        // Backfill category_id for existing restaurants
        $categoryMap = DB::table('categories')->pluck('id', 'nama');
        foreach (DB::table('restaurants')->select('id', 'kategori')->get() as $resto) {
            if ($resto->kategori && isset($categoryMap[$resto->kategori])) {
                DB::table('restaurants')
                    ->where('id', $resto->id)
                    ->update(['category_id' => $categoryMap[$resto->kategori]]);
            }
        }

        Schema::table('menu_items', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('method')->default('QRIS');
            $table->unsignedInteger('amount');
            $table->string('status')->default('paid'); // pending | paid | failed | refunded
            $table->string('transaction_ref')->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // Backfill payment records for existing orders
        foreach (DB::table('orders')->get() as $order) {
            $isPaid = $order->payment_method === 'QRIS' || $order->status === 'Selesai';
            DB::table('payments')->insertOrIgnore([
                'order_id' => $order->id,
                'method' => $order->payment_method,
                'amount' => $order->total_amount,
                'status' => $isPaid ? 'paid' : 'pending',
                'transaction_ref' => 'PAY-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) . '-' . Str::upper(Str::random(4)),
                'paid_at' => $isPaid ? ($order->verified_at ?? $order->created_at ?? $now) : null,
                'created_at' => $order->created_at ?? $now,
                'updated_at' => $order->updated_at ?? $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['phone', 'description', 'is_verified']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });

        Schema::dropIfExists('categories');
    }
};
