<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lokasi_kebun_id')->constrained('lokasi_kebun')->onDelete('cascade');
            $table->date('tanggal_estimasi');
            $table->decimal('estimasi_jumlah', 10, 2);
            $table->enum('satuan', ['Kg', 'Ton'])->default('Kg');
            $table->enum('status', ['Menunggu', 'Diterima', 'Dibatalkan'])->default('Menunggu');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimasi');
    }
};
