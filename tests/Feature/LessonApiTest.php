<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_lessons(): void
    {
        // Arrange
        Lesson::factory()->count(5)->create();

        // Act
        $response = $this->getJson('/api/lessons');

        // Assert
        $response->assertStatus(200)
                 ->assertJsonCount(5, 'data');
    }

    public function test_can_create_lesson(): void
    {
        $teacher = User::factory()->create();

        $lessonData = [
            'title' => 'Math 101',
            'description' => 'Introduction to Algebra',
            'teacher_id' => $teacher->id,
            'scheduled_at' => now()->addDay(),
        ];

        $response = $this->postJson('/api/lessons', $lessonData);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Math 101']);

        $this->assertDatabaseHas('lessons', ['title' => 'Math 101']);
    }
}