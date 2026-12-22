<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_number' => 'KJ-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'service_id' => Service::factory(),
            'user_id' => User::factory(),
            'visit_date' => now()->toDateString(),
            'visit_status' => Visit::MENUNGGU_PEMERIKSAAN,
        ];
    }
}
