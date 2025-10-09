<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->when(
                $request->user() && (
                    $request->user()->id === $this->id ||
                    $request->user()->role === 'admin' ||
                    $request->user()->id === $this->parent_id
                ),
                $this->email
            ),
            'role' => $this->role,
            'phone' => $this->when(
                $request->user()?->id === $this->id,
                $this->phone
            ),
            'birth_date' => $this->when(
                $request->user() && (
                    $request->user()->id === $this->id ||
                    $request->user()->id === $this->parent_id
                ),
                $this->birth_date?->toDateString()
            ),
            'grade_level' => $this->when(
                $this->isStudent(),
                $this->grade_level
            ),
            'bio' => $this->when(
                $this->isTeacher(),
                $this->bio
            ),
            'is_active' => $this->is_active,

            // Relationships
            'parent' => $this->when(
                $this->isStudent() && $this->relationLoaded('parent'),
                function () {
                    return [
                        'id' => $this->parent->id,
                        'name' => $this->parent->name,
                    ];
                }
            ),
            'children' => $this->when(
                $this->isParent() && $this->relationLoaded('children'),
                UserResource::collection($this->children)
            ),

            // Stats
            'stats' => $this->when(
                $request->user()?->id === $this->id,
                function () use ($request) {
                    if ($this->isTeacher()) {
                        return [
                            'total_lessons' => $this->taughtLessons()->count(),
                            'upcoming_lessons' => $this->taughtLessons()
                                ->where('scheduled_at', '>', now())
                                ->where('status', 'scheduled')
                                ->count(),
                        ];
                    } elseif ($this->isParent()) {
                        return [
                            'children_count' => $this->children()->count(),
                            'active_subscriptions' => $this->subscriptions()
                                ->where('status', 'active')
                                ->count(),
                        ];
                    } elseif ($this->isStudent()) {
                        return [
                            'total_bookings' => $this->bookings()->count(),
                            'upcoming_lessons' => $this->bookings()
                                ->whereHas('lesson', fn($q) => $q->where('scheduled_at', '>', now()))
                                ->where('status', 'confirmed')
                                ->count(),
                        ];
                    }
                    return null;
                }
            ),

            'email_verified_at' => $this->when(
                $request->user()?->id === $this->id,
                $this->email_verified_at?->toIso8601String()
            ),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
