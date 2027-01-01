<?php

namespace Database\Factories;

use App\Models\KelompokTarifApotik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KelompokTarifApotik>
 */
class KelompokTarifApotikFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legacy_id' => null,
            'nama' => 'Tarif Apotik '.fake()->words(2, true),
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
