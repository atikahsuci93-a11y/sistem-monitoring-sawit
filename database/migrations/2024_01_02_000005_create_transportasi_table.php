<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transportasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_kendaraan', 100);
            $table->string('plat_nomor', 20)->unique();

            $table->decimal('kapasitas', 10, 2)->nullable();
            $table->enum('status', ['Tersedia', 'Digunakan', 'Perbaikan'])->default('Tersedia');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transportasi');
    }
};
