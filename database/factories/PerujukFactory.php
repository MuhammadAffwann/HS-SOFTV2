<?php

namespace Database\Factories;

use App\Models\Perujuk;
use App\Models\Rujukan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Perujuk>
 */
class PerujukFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'rujukan_id' => Rujukan::factory(),
            'nama' => fake()->name(),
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
