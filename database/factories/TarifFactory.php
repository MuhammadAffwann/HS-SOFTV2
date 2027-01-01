<?php

namespace Database\Factories;

use App\Models\PasienKelompok;
use App\Models\Rujukan;
use App\Models\Tarif;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tarif>
 */
class TarifFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'id_unit' => fake()->numberBetween(1, 6),
            'id_produk' => fake()->numberBetween(1, 1000),
            'pasien_kelompok_id' => PasienKelompok::factory(),
            'rujukan_id' => Rujukan::factory(),
            'harga' => fake()->randomFloat(2, 10000, 1000000),
        ];
    }
}
