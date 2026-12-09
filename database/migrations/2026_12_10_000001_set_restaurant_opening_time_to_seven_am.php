<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('restaurants')->update(['jam_buka' => '07:00:00']);
    }

    public function down(): void
    {
        // Existing opening times cannot be reconstructed after this data update.
    }
};
