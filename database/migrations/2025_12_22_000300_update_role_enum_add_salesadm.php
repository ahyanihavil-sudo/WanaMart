<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum to include 'salesadm'
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','user','kasir','salesadm') NOT NULL DEFAULT 'user'");
    }

    public function down(): void
    {
        // Revert back to previous enum without 'salesadm'
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','user','kasir') NOT NULL DEFAULT 'user'");
    }
};
