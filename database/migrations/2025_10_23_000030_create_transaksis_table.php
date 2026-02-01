<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('varian_id');
            $table->unsignedBigInteger('customer_id');
            $table->integer('jumlah_varian');
            $table->enum('status_bayar', ['belum_terbayar','terbayar'])->default('belum_terbayar');
            $table->string('alamat_kirim')->nullable();
            $table->enum('status_kirim', ['pending','dikirim','diterima'])->default('pending');
            $table->boolean('konfirm_kirim')->default(false);
            $table->timestamps();

            $table->foreign('varian_id')->references('id')->on('varian_produks')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
