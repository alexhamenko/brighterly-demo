<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'Introduction to Algebra',
                'Geometry Basics',
                'Fractions and Decimals',
                'Pre-Calculus Fundamentals',
                'Mathematical Problem Solving'
            ]),
            'description' => fake()->paragraph(),
            'teacher_id' => User::factory()->create(['role' => 'teacher']),
            'subject' => fake()->randomElement(['math', 'algebra', 'geometry', 'calculus']),
            'grade_level' => fake()->numberBetween(1, 12),
            'duration' => fake()->randomElement([30, 45, 60]),
            'max_students' => fake()->randomElement([1, 2, 3, 5]),
            'price' => fake()->randomFloat(2, 20, 100),
            'status' => 'scheduled',
            'scheduled_at' => fake()->dateTimeBetween('now', '+30 days'),
            'meeting_link' => fake()->url(),
        ];
    }
}