<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'doctor_name' => 'dr. '.fake()->name(),
            'specialization' => 'Umum',
            'license_number' => 'STR-'.fake()->unique()->numerify('########'),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
