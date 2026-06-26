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
            $table->foreignId('lokasi_kebun_id')->nullable()->constrained('lokasi_kebun')->onDelete('set null');
            $table->foreignId('transportasi_id')->nullable()->constrained('transportasi')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penugasan_logistiks', function (Blueprint $table) {
            $table->dropForeign(['lokasi_kebun_id']);
            $table->dropForeign(['transportasi_id']);
            $table->dropColumn(['lokasi_kebun_id', 'transportasi_id']);
        });
    }
};
