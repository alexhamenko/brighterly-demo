<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id', 'student_id', 'booked_by', 'status',
        'cancellation_reason', 'cancelled_at',
        'attendance_score', 'feedback'
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->whereHas('lesson', function ($q) {
            $q->where('scheduled_at', '>', now());
        })->where('status', 'confirmed');
    }
}