<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lokasi_kebun_id')->constrained('lokasi_kebun')->onDelete('cascade');
            $table->foreignId('tenaga_pemanen_id')->constrained('tenaga_pemanen')->onDelete('cascade');
            $table->foreignId('transportasi_id')->nullable()->constrained('transportasi')->onDelete('set null');
            $table->foreignId('estimasi_id')->nullable()->constrained('estimasi')->onDelete('set null');
            $table->date('tanggal_panen');
            $table->decimal('jumlah', 10, 2);
            $table->enum('satuan', ['Kg', 'Ton'])->default('Kg');
            $table->decimal('berat_total', 10, 2)->nullable();
            $table->enum('status', ['Proses', 'Selesai', 'Batal'])->default('Proses');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panen');
    }
};
