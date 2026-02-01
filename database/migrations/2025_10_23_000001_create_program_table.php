<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program', function (Blueprint $table) {
            $table->bigIncrements('id_program');
            $table->string('nama_program');
            $table->string('gambar_program')->nullable();
            $table->date('mulai_program')->nullable();
            $table->date('akhir_program')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program');
    }
};
