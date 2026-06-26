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
        Schema::create('penugasan_logistiks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_tugas', ['Driver', 'Staff_Gudang']);
            $table->date('tanggal_tugas');
            $table->string('deskripsi')->nullable();
            // Kolom foto untuk Driver
            $table->string('foto_pengambilan')->nullable();
            $table->string('foto_pengantaran')->nullable();
            $table->string('foto_drop')->nullable();
            // Kolom foto untuk Staff Gudang
            $table->string('foto_packing')->nullable();
            $table->string('foto_loading')->nullable();
            $table->string('foto_selesai')->nullable();
            $table->enum('status', ['Proses', 'Selesai', 'Batal'])->default('Proses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penugasan_logistiks');
    }
};
