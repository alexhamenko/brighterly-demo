<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'description', 'teacher_id', 'subject',
        'grade_level', 'duration', 'max_students', 'price',
        'status', 'scheduled_at', 'started_at', 'ended_at',
        'meeting_link', 'notes'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
                     ->where('status', 'scheduled')
                     ->orderBy('scheduled_at');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'scheduled')
                     ->whereColumn('max_students', '>', function ($query) {
                         $query->selectRaw('count(*)')
                               ->from('bookings')
                               ->whereColumn('lesson_id', 'lessons.id')
                               ->where('status', 'confirmed');
                     });
    }

    // Helpers
    public function isAvailable(): bool
    {
        $confirmedBookings = $this->bookings()
                                  ->where('status', 'confirmed')
                                  ->count();

        return $confirmedBookings < $this->max_students;
    }

    public function canBeCancelled(): bool
    {
        return $this->scheduled_at->isFuture()
               && in_array($this->status, ['scheduled']);
    }
}