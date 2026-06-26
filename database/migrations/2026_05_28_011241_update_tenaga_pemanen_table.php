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
        Schema::table('tenaga_pemanen', function (Blueprint $table) {
            // Tambahkan kolom karyawan_id terlebih dahulu (nullable sementara untuk migrasi)
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawan')->onDelete('cascade')->after('id');

            // Hapus kolom biodata yang redundan
            $table->dropColumn(['nama', 'no_ktp', 'no_telepon', 'alamat', 'tanggal_lahir', 'jenis_kelamin', 'status', 'tanggal_masuk', 'foto']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenaga_pemanen', function (Blueprint $table) {
            // Kembalikan kolom yang dihapus
            $table->string('nama', 100);
            $table->string('no_ktp', 20)->unique()->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif', 'Cuti'])->default('Aktif');
            $table->date('tanggal_masuk')->nullable();
            $table->text('foto')->nullable();

            // Hapus foreign key dan kolom karyawan_id
            $table->dropForeign(['karyawan_id']);
            $table->dropColumn('karyawan_id');
        });
    }
};
