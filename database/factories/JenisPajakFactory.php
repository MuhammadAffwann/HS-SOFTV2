<?php

namespace Database\Factories;

use App\Models\JenisPajak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JenisPajak>
 */
class JenisPajakFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'nama' => 'Pajak '.fake()->word(),
            'persen_pajak' => fake()->randomElement(['0.00', '10.00', '11.00', '12.00']),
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
