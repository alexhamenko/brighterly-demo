<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'student_id', 'plan', 'status',
        'lessons_per_month', 'lessons_used', 'price',
        'payment_method', 'starts_at', 'ends_at', 'cancelled_at'
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'cancelled_at' => 'date',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('ends_at', '>', now());
    }

    // Helpers
    public function hasLessonsLeft(): bool
    {
        return $this->lessons_used < $this->lessons_per_month;
    }

    public function incrementLessonsUsed(): void
    {
        $this->increment('lessons_used');
    }

    public function isExpired(): bool
    {
        return $this->ends_at->isPast();
    }
}