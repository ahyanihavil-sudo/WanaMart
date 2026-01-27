<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Make customer_id nullable to allow walk-in sales without a customer record
        DB::statement('ALTER TABLE transaksis MODIFY customer_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        // Revert to NOT NULL (will fail if rows contain NULLs)
        DB::statement("ALTER TABLE transaksis MODIFY customer_id BIGINT UNSIGNED NOT NULL");
    }
};
