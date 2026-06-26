<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rewards', function (Blueprint $table) {
            // MENGUBAH KOLOM PANEN_ID AGAR BOLEH KOSONG (NULLABLE)
            $table->foreignId('panen_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('rewards', function (Blueprint $table) {
            $table->foreignId('panen_id')->nullable(false)->change();
        });
    }
};
