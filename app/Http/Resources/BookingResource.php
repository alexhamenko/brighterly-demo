<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lesson' => [
                'id' => $this->lesson->id,
                'title' => $this->lesson->title,
                'subject' => $this->lesson->subject,
                'scheduled_at' => $this->lesson->scheduled_at->toIso8601String(),
                'duration' => $this->lesson->duration,
                'price' => $this->lesson->price,
                'status' => $this->lesson->status,
                'meeting_link' => $this->when(
                    $request->user() && (
                        $request->user()->id === $this->lesson->teacher_id ||
                        $request->user()->id === $this->student_id ||
                        $request->user()->id === $this->booked_by
                    ),
                    $this->lesson->meeting_link
                ),
            ],
            'teacher' => [
                'id' => $this->lesson->teacher->id,
                'name' => $this->lesson->teacher->name,
                'email' => $this->when(
                    $request->user()?->id === $this->booked_by,
                    $this->lesson->teacher->email
                ),
            ],
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'grade_level' => $this->student->grade_level,
            ],
            'booked_by' => [
                'id' => $this->bookedBy->id,
                'name' => $this->bookedBy->name,
            ],
            'status' => $this->status,
            'cancellation_reason' => $this->cancellation_reason,
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'attendance_score' => $this->attendance_score,
            'feedback' => $this->feedback,
            'can_cancel' => $this->lesson->canBeCancelled() && $this->status === 'confirmed',
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
