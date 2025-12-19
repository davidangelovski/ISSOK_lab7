<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        $courses = Course::all();

        $course = $courses->isNotEmpty()
            ? $courses->random()
            : Course::factory()->create();

        return [
            'course_id' => $course->id,
            'student_name' => $this->faker->name(),
            'seats_requested' => $this->faker->numberBetween(1, 3),
            'status' => $this->faker->randomElement(['pending', 'approved', 'dropped']),
        ];
    }
}

