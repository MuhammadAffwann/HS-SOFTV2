<?php

namespace Database\Factories;

use App\Models\Asuransi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asuransi>
 */
class AsuransiFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'parent_id' => null,
            'nama' => fake()->company(),
            'disc_obat' => fake()->numberBetween(0, 25),
            'is_rates_of_holiday' => fake()->boolean(),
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
