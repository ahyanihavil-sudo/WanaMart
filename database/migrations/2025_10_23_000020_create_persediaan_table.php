<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('persediaan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('varian_id');
            $table->integer('jumlah_persediaan')->default(0);
            $table->timestamps();

            $table->foreign('varian_id')->references('id')->on('varian_produks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persediaan');
    }
};
