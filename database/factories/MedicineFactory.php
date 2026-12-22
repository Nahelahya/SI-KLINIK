<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicine>
 */
class MedicineFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'medicine_name' => fake()->words(2, true),
            'unit' => fake()->randomElement(['Strip', 'Botol', 'Kotak']),
            'price' => fake()->randomElement([8000, 10000, 15000, 25000]),
            'stock' => fake()->numberBetween(5, 100),
        ];
    }
}
