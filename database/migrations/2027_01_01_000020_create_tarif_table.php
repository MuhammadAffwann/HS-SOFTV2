<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->unsignedInteger('id_unit');
            $table->unsignedBigInteger('id_produk');
            $table->foreignId('pasien_kelompok_id')->constrained('pasien_kelompok')->restrictOnDelete();
            $table->foreignId('rujukan_id')->constrained('rujukan')->restrictOnDelete();
            $table->decimal('harga', 15, 2)->default(0);
            $table->timestamps();

            // unique belum diterapkan, tunggu analisis data
            $table->index(
                ['id_unit', 'id_produk', 'pasien_kelompok_id', 'rujukan_id'],
                'tarif_unit_produk_kelompok_rujukan_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};
