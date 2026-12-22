<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomElement([50000, 75000, 100000]),
        ];
    }
}
