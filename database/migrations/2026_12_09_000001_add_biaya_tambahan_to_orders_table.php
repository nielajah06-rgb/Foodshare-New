<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'biaya_tambahan')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedInteger('biaya_tambahan')->default(0)->after('total_amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'biaya_tambahan')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('biaya_tambahan');
            });
        }
    }
};
