<?php

namespace Database\Factories;

use App\Models\Negara;
use App\Models\Provinsi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provinsi>
 */
class ProvinsiFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'negara_id' => Negara::factory(),
            'nama' => fake()->state(),
            'id_administrative_code' => fake()->optional()->numerify('##'),
        ];
    }
}
