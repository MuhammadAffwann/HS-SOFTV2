<?php

namespace Database\Factories;

use App\Models\Kota;
use App\Models\Provinsi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kota>
 */
class KotaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'provinsi_id' => Provinsi::factory(),
            'nama' => fake()->city(),
            'id_administrative_code' => fake()->optional()->numerify('####'),
        ];
    }
}
