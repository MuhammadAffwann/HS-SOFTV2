<?php

namespace Database\Factories;

use App\Models\Asuransi;
use App\Models\BiayaAdminPerPasien;
use App\Models\Poli;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BiayaAdminPerPasien>
 */
class BiayaAdminPerPasienFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'asuransi_id' => Asuransi::factory(),
            'id_unit' => fake()->optional()->numberBetween(1, 6),
            'poli_id' => Poli::factory(),
            'admin' => fake()->randomFloat(2, 0, 50000),
            'konsul' => fake()->randomFloat(2, 0, 150000),
            'bpjs' => fake()->randomFloat(2, 0, 50000),
            'plafon_obat' => fake()->randomFloat(2, 0, 500000),
            'plafon_abhp' => fake()->randomFloat(2, 0, 500000),
            'plafon_tindakan' => fake()->randomFloat(2, 0, 1000000),
            'plafon_lab' => fake()->optional()->randomFloat(2, 0, 500000),
        ];
    }
}
