<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'teacher' => [
                'id' => $this->teacher->id,
                'name' => $this->teacher->name,
                'bio' => $this->teacher->bio,
            ],
            'subject' => $this->subject,
            'grade_level' => $this->grade_level,
            'duration' => $this->duration,
            'max_students' => $this->max_students,
            'price' => $this->price,
            'status' => $this->status,
            'scheduled_at' => $this->scheduled_at->toIso8601String(),
            'meeting_link' => $this->when($request->user()?->id === $this->teacher_id, $this->meeting_link),
            'is_available' => $this->isAvailable(),
            'bookings_count' => $this->bookings()->where('status', 'confirmed')->count(),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}