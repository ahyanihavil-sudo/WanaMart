<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->renameColumn('pabrikan', 'mitra');
            $table->dropColumn('ukuran');
            $table->dropColumn('satuan');
            $table->integer('jumlah_produk')->nullable()->after('mitra');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->renameColumn('mitra', 'pabrikan');
            $table->string('ukuran')->nullable()->after('pabrikan');
            $table->string('satuan')->nullable()->after('ukuran');
            $table->dropColumn('jumlah_produk');
        });
    }
};
