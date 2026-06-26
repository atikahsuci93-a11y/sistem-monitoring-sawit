<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_kebun', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kebun', 100);
            $table->string('lokasi', 200);
            $table->decimal('luas', 10, 2)->nullable();
            $table->enum('jenis_tanaman', ['Karet', 'Kelapa Sawit', 'Kakao', 'Kopi', 'Teh', 'Lainnya'])->default('Karet');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Aktif', 'Tidak Aktif', 'Pemeliharaan'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_kebun');
    }
};
