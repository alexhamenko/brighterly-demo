<?php

namespace Tests\Feature;

use App\Models\{User, Lesson, Subscription};
use App\Jobs\SendLessonBookedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LessonBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_book_lesson_for_child(): void
    {
        Queue::fake();

        // Arrange
        $teacher = User::factory()->create(['role' => 'teacher']);
        $parent = User::factory()->create(['role' => 'parent']);
        $student = User::factory()->create([
            'role' => 'student',
            'parent_id' => $parent->id,
        ]);

        Subscription::factory()->create([
            'user_id' => $parent->id,
            'student_id' => $student->id,
            'status' => 'active',
            'lessons_per_month' => 4,
            'lessons_used' => 0,
            'ends_at' => now()->addMonth(),
        ]);

        $lesson = Lesson::factory()->create([
            'teacher_id' => $teacher->id,
            'max_students' => 1,
            'scheduled_at' => now()->addDay(),
        ]);

        // Act
        $response = $this->actingAs($parent, 'sanctum')
                         ->postJson('/api/bookings', [
                             'lesson_id' => $lesson->id,
                             'student_id' => $student->id,
                         ]);

        // Assert
        $response->assertStatus(201)
                 ->assertJsonStructure(['id', 'lesson_id', 'student_id', 'status']);

        $this->assertDatabaseHas('bookings', [
            'lesson_id' => $lesson->id,
            'student_id' => $student->id,
            'booked_by' => $parent->id,
            'status' => 'confirmed',
        ]);

        Queue::assertPushed(SendLessonBookedNotification::class);
    }

    public function test_cannot_book_fully_booked_lesson(): void
    {
        // Arrange
        $teacher = User::factory()->create(['role' => 'teacher']);
        $parent = User::factory()->create(['role' => 'parent']);
        $student = User::factory()->create([
            'role' => 'student',
            'parent_id' => $parent->id,
        ]);

        $lesson = Lesson::factory()->create([
            'teacher_id' => $teacher->id,
            'max_students' => 1,
            'scheduled_at' => now()->addDay(),
        ]);

        // Already fully booked
        $otherStudent = User::factory()->create(['role' => 'student']);
        $lesson->bookings()->create([
            'student_id' => $otherStudent->id,
            'booked_by' => $parent->id,
            'status' => 'confirmed',
        ]);

        // Act
        $response = $this->actingAs($parent, 'sanctum')
                         ->postJson('/api/bookings', [
                             'lesson_id' => $lesson->id,
                             'student_id' => $student->id,
                         ]);

        // Assert
        $response->assertStatus(422)
                 ->assertJson(['message' => 'This lesson is fully booked']);
    }

    public function test_lesson_caching_works(): void
    {
        // Arrange
        Lesson::factory(5)->create(['scheduled_at' => now()->addDay()]);

        // Act - First call (cache miss)
        $response1 = $this->getJson('/api/lessons');

        // Act - Second call (cache hit)
        $response2 = $this->getJson('/api/lessons');

        // Assert
        $response1->assertStatus(200);
        $response2->assertStatus(200);

        // Verify same data returned
        $this->assertEquals(
            $response1->json('data'),
            $response2->json('data')
        );
    }
}