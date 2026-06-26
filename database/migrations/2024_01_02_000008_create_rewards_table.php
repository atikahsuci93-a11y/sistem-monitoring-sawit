<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenaga_pemanen_id')->constrained('tenaga_pemanen')->onDelete('cascade');
            $table->foreignId('panen_id')->constrained('panen')->onDelete('cascade');
            $table->string('kode_kupon', 50)->unique();
            $table->string('jenis_reward', 100);
            $table->decimal('nilai_reward', 10, 2)->default(0);
            $table->enum('status', ['Aktif', 'Digunakan', 'Kadaluarsa'])->default('Aktif');
            $table->date('tanggal_reward');
            $table->date('tanggal_expired')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
