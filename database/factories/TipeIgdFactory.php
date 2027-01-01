<?php

namespace Database\Factories;

use App\Models\TipeIgd;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipeIgd>
 */
class TipeIgdFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'nama' => 'IGD '.fake()->words(2, true),
            'harga' => fake()->randomFloat(2, 50000, 500000),
            'jumlah_bed' => fake()->numberBetween(1, 20),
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
