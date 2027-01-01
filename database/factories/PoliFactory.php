<?php

namespace Database\Factories;

use App\Models\Poli;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Poli>
 */
class PoliFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'parent_id' => null,
            'kode' => strtoupper(fake()->unique()->bothify('POL-###')),
            'nama' => 'Poli '.fake()->words(2, true),
            'biaya_admin' => fake()->randomFloat(2, 0, 100000),
            'kode_poli_bpjs' => fake()->optional()->numerify('###'),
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
