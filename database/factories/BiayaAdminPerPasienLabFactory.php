<?php

namespace Database\Factories;

use App\Models\BiayaAdminPerPasien;
use App\Models\BiayaAdminPerPasienLab;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BiayaAdminPerPasienLab>
 */
class BiayaAdminPerPasienLabFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'biayaadminperpasien_id' => BiayaAdminPerPasien::factory(),
            'pemeriksaan_lab_id' => fake()->optional()->numberBetween(1, 100),
        ];
    }
}
