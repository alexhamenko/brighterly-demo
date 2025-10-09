<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->booked_by ||
               $user->id === $booking->student_id ||
               $user->id === $booking->lesson->teacher_id ||
               $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->isParent();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->id === $booking->booked_by || $user->role === 'admin';
    }
}