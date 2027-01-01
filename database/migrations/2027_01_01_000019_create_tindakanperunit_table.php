<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tindakanperunit', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('tindakan_id')->constrained('tindakan')->restrictOnDelete();
            $table->unsignedInteger('id_unit');
            $table->foreignId('poli_id')->nullable()->constrained('poli')->restrictOnDelete();
            $table->decimal('tarif', 15, 2)->default(0);
            $table->decimal('tarif_perawat', 15, 2)->default(0);
            $table->decimal('fee_hs', 15, 2)->default(0);
            $table->timestamps();

            // unique belum diterapkan, tunggu analisis data
            $table->index(['tindakan_id', 'id_unit', 'poli_id'], 'tindakanperunit_tindakan_unit_poli_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tindakanperunit');
    }
};
