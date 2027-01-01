<?php

namespace Database\Factories;

use App\Models\BiayaAdmin;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BiayaAdmin>
 */
class BiayaAdminFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'biaya' => fake()->randomFloat(2, 10000, 50000),
            'biaya_member' => fake()->randomFloat(2, 0, 25000),
            'max_bpjs' => fake()->optional()->numberBetween(10, 200),
            'biaya_admin_bpjs' => fake()->randomFloat(2, 0, 30000),
            'biaya_sesi_per_lab' => fake()->randomFloat(2, 0, 50000),
            'biaya_admin_lab' => fake()->randomFloat(2, 0, 25000),
            'biaya_racik_obat' => fake()->randomFloat(2, 0, 20000),
            'tarif_tanggal_merah' => fake()->randomFloat(2, 0, 50000),
        ];
    }
}
