<?php

namespace Database\Factories;

use App\Models\KelompokTarifProduk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KelompokTarifProduk>
 */
class KelompokTarifProdukFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'nama' => 'Tarif Produk '.fake()->words(2, true),
            'aktif' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes): array => [
            'aktif' => false,
        ]);
    }
}
