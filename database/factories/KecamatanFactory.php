<?php

namespace Database\Factories;

use App\Models\Kecamatan;
use App\Models\Kota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kecamatan>
 */
class KecamatanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'kota_id' => Kota::factory(),
            'nama' => 'Kecamatan '.fake()->city(),
            'id_administrative_code' => fake()->optional()->numerify('######'),
        ];
    }
}
