<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Everyone can view lessons
    }

    public function view(User $user, Lesson $lesson): bool
    {
        return true; // Everyone can view a lesson
    }

    public function create(User $user): bool
    {
        return $user->isTeacher() || $user->role === 'admin';
    }

    public function update(User $user, Lesson $lesson): bool
    {
        return $user->id === $lesson->teacher_id || $user->role === 'admin';
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->id === $lesson->teacher_id || $user->role === 'admin';
    }
}