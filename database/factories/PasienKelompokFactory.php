<?php

namespace Database\Factories;

use App\Models\PasienKelompok;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PasienKelompok>
 */
class PasienKelompokFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'nama' => 'Kelompok '.fake()->words(2, true),
            'kategori' => fake()->numberBetween(0, 3),
            'persen_diskon' => fake()->numberBetween(0, 50),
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
