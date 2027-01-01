<?php

namespace Database\Factories;

use App\Models\Asuransi;
use App\Models\BiayaRacikPerAsuransi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BiayaRacikPerAsuransi>
 */
class BiayaRacikPerAsuransiFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'asuransi_id' => Asuransi::factory(),
            'harga' => fake()->randomFloat(2, 0, 25000),
        ];
    }

    public function umum(): static
    {
        return $this->state(fn (array $attributes): array => [
            'asuransi_id' => null,
        ]);
    }
}
