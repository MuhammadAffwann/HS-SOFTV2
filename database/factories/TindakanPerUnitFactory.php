<?php

namespace Database\Factories;

use App\Models\Poli;
use App\Models\Tindakan;
use App\Models\TindakanPerUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TindakanPerUnit>
 */
class TindakanPerUnitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'tindakan_id' => Tindakan::factory(),
            'id_unit' => fake()->numberBetween(1, 6),
            'poli_id' => Poli::factory(),
            'tarif' => fake()->randomFloat(2, 10000, 500000),
            'tarif_perawat' => fake()->randomFloat(2, 0, 100000),
            'fee_hs' => fake()->randomFloat(2, 0, 100000),
        ];
    }
}
