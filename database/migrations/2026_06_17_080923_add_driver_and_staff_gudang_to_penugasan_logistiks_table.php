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
        Schema::table('penugasan_logistiks', function (Blueprint $table) {
            // Tambahkan kolom baru
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null')->after('user_id');
            $table->foreignId('staff_gudang_id')->nullable()->constrained('users')->onDelete('set null')->after('driver_id');
            
            // Rename dan tambah kolom foto sesuai rencana
            $table->renameColumn('foto_packing', 'foto_pengemasan');
            $table->renameColumn('foto_loading', 'foto_proses_pengantaran');
            $table->renameColumn('foto_drop', 'foto_drop_barang');
            
            // Hapus kolom user_id yang lama (opsional, tapi kita tidak butuh)
            $table->dropColumn('jenis_tugas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penugasan_logistiks', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->dropForeign(['staff_gudang_id']);
            $table->dropColumn(['driver_id', 'staff_gudang_id']);
            
            $table->renameColumn('foto_pengemasan', 'foto_packing');
            $table->renameColumn('foto_proses_pengantaran', 'foto_loading');
            $table->renameColumn('foto_drop_barang', 'foto_drop');
            
            $table->enum('jenis_tugas', ['Driver', 'Staff_Gudang'])->default('Driver');
        });
    }
};
