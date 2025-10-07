<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lesson;
use App\Models\Booking;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@mathkids.com',
            'role' => 'admin',
        ]);

        // Teachers
        $teachers = User::factory(5)->create([
            'role' => 'teacher',
            'bio' => 'Experienced math teacher with 10+ years',
        ]);

        // Parents with Students
        for ($i = 0; $i < 10; $i++) {
            $parent = User::factory()->create([
                'role' => 'parent',
                'email' => "parent{$i}@example.com",
            ]);

            // 1-3 children per parent
            $children = User::factory(rand(1, 3))->create([
                'role' => 'student',
                'parent_id' => $parent->id,
                'grade_level' => rand(1, 12),
            ]);

            // Subscriptions for each child
            foreach ($children as $child) {
                Subscription::factory()->create([
                    'user_id' => $parent->id,
                    'student_id' => $child->id,
                    'plan' => fake()->randomElement(['trial', 'basic', 'premium']),
                    'status' => 'active',
                    'lessons_per_month' => match(fake()->randomElement(['trial', 'basic', 'premium'])) {
                        'trial' => 2,
                        'basic' => 4,
                        'premium' => 8,
                    },
                    'price' => match(fake()->randomElement(['trial', 'basic', 'premium'])) {
                        'trial' => 0,
                        'basic' => 99,
                        'premium' => 199,
                    },
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(),
                ]);
            }
        }

        // Lessons
        foreach ($teachers as $teacher) {
            Lesson::factory(rand(5, 10))->create([
                'teacher_id' => $teacher->id,
            ]);
        }

        // Bookings
        $students = User::where('role', 'student')->get();
        $lessons = Lesson::all();

        foreach ($students as $student) {
            $randomLessons = $lessons->random(rand(2, 5));

            foreach ($randomLessons as $lesson) {
                if ($lesson->isAvailable()) {
                    Booking::create([
                        'lesson_id' => $lesson->id,
                        'student_id' => $student->id,
                        'booked_by' => $student->parent_id,
                        'status' => fake()->randomElement(['confirmed', 'pending']),
                    ]);
                }
            }
        }
    }
}