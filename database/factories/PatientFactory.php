<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nik' => (string) fake()->unique()->numberBetween(1000000000000000, 9999999999999999),
            'name' => fake()->name(),
            'birth_date' => fake()->date(),
            'gender' => fake()->randomElement(['L', 'P']),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
