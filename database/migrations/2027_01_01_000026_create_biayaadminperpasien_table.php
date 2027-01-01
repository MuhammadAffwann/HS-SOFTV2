<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biayaadminperpasien', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('asuransi_id')->nullable()->constrained('asuransi')->restrictOnDelete();
            $table->unsignedInteger('id_unit')->nullable();
            $table->foreignId('poli_id')->nullable()->constrained('poli')->restrictOnDelete();
            $table->decimal('admin', 15, 2)->default(0);
            $table->decimal('konsul', 15, 2)->default(0);
            $table->decimal('bpjs', 15, 2)->default(0);
            $table->decimal('plafon_obat', 15, 2)->default(0);
            $table->decimal('plafon_abhp', 15, 2)->default(0);
            $table->decimal('plafon_tindakan', 15, 2)->default(0);
            $table->decimal('plafon_lab', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biayaadminperpasien');
    }
};
