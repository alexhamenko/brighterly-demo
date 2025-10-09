<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->when(
                    $request->user() && (
                        $request->user()->id === $this->user_id ||
                        $request->user()->role === 'admin'
                    ),
                    $this->user->email
                ),
            ],
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'grade_level' => $this->student->grade_level,
            ],
            'plan' => $this->plan,
            'plan_details' => [
                'name' => ucfirst($this->plan),
                'lessons_per_month' => $this->lessons_per_month,
                'price' => $this->price,
            ],
            'status' => $this->status,
            'lessons_used' => $this->lessons_used,
            'lessons_remaining' => max(0, $this->lessons_per_month - $this->lessons_used),
            'usage_percentage' => $this->lessons_per_month > 0
                ? round(($this->lessons_used / $this->lessons_per_month) * 100, 1)
                : 0,
            'has_lessons_left' => $this->hasLessonsLeft(),
            'is_expired' => $this->isExpired(),
            'is_active' => $this->status === 'active' && !$this->isExpired(),
            'payment_method' => $this->when(
                $request->user() && (
                    $request->user()->id === $this->user_id ||
                    $request->user()->role === 'admin'
                ),
                $this->payment_method
            ),
            'starts_at' => $this->starts_at->toDateString(),
            'ends_at' => $this->ends_at->toDateString(),
            'days_remaining' => max(0, now()->diffInDays($this->ends_at, false)),
            'cancelled_at' => $this->cancelled_at?->toDateString(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
