<?php

namespace Database\Factories;

use App\Models\Tindakan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tindakan>
 */
class TindakanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'kode' => strtoupper(fake()->unique()->bothify('TDK-####')),
            'nama' => 'Tindakan '.fake()->words(3, true),
            'autocharge' => fake()->numberBetween(0, 1),
            'reccurent' => fake()->numberBetween(0, 1),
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
