<?php

namespace Database\Factories;

use App\Models\Kecamatan;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wilayah>
 */
class WilayahFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'kecamatan_id' => Kecamatan::factory(),
            'kode' => fake()->optional()->numerify('#####'),
            'nama' => 'Kelurahan '.fake()->streetName(),
            'id_administrative_code' => fake()->optional()->numerify('##########'),
        ];
    }
}
