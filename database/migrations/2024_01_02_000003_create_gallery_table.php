<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255);
            $table->foreignId('lokasi_kebun_id')->nullable()->constrained('lokasi_kebun')->onDelete('set null');
            $table->enum('kategori', ['Panen', 'Kebun', 'Kegiatan', 'Lainnya'])->default('Panen');
            $table->date('tanggal')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery');
    }
};
