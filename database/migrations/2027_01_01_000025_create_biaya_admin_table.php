<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_admin', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->decimal('biaya', 15, 2)->default(0);
            $table->decimal('biaya_member', 15, 2)->default(0);
            $table->unsignedInteger('max_bpjs')->nullable();
            $table->decimal('biaya_admin_bpjs', 15, 2)->default(0);
            $table->decimal('biaya_sesi_per_lab', 15, 2)->default(0);
            $table->decimal('biaya_admin_lab', 15, 2)->default(0);
            $table->decimal('biaya_racik_obat', 15, 2)->default(0);
            $table->decimal('tarif_tanggal_merah', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_admin');
    }
};
