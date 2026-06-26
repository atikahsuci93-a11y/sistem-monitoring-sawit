<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // PERBAIKAN: Mengubah opsi enum jabatan mengikuti instruksi revisi terbaru dosen
        if (config('database.default') === 'mysql') {
            DB::statement("ALTER TABLE karyawan MODIFY COLUMN jabatan ENUM('Pimpinan', 'Staf', 'Driver', 'Staff Gudang') NOT NULL DEFAULT 'Staf'");
        } else {
            // Jalur aman jika Anda menggunakan database SQLite/PostgreSQL saat testing
            Schema::table('karyawan', function (Blueprint $table) {
                $table->string('jabatan')->default('Staf')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('database.default') === 'mysql') {
            // Mengembalikan ke opsi jabataan lama jika migrasi di-rollback
            DB::statement("ALTER TABLE karyawan MODIFY COLUMN jabatan ENUM('Supervisor', 'Mandor', 'Staf', 'Admin', 'Lainnya') NOT NULL DEFAULT 'Staf'");
        } else {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->string('jabatan')->default('Staf')->change();
            });
        }
    }
};
