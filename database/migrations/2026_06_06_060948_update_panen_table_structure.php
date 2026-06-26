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
        Schema::table('panen', function (Blueprint $table) {
            $table->dropForeign(['transportasi_id']);
            $table->dropForeign(['estimasi_id']);
            $table->dropColumn(['transportasi_id', 'estimasi_id', 'satuan', 'berat_total']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('panen', function (Blueprint $table) {
            $table->foreignId('transportasi_id')->nullable()->constrained('transportasi')->onDelete('set null');
            $table->foreignId('estimasi_id')->nullable()->constrained('estimasi')->onDelete('set null');
            $table->enum('satuan', ['Kg', 'Ton'])->default('Kg');
            $table->decimal('berat_total', 10, 2)->nullable();
        });
    }
};
