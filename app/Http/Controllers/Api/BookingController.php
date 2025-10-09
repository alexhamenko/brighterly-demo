<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lesson;
use App\Jobs\SendLessonBookedNotification;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Booking::with('lesson.teacher', 'student');

        if ($user->isParent()) {
            $query->where('booked_by', $user->id);
        } elseif ($user->isStudent()) {
            $query->where('student_id', $user->id);
        } elseif ($user->isTeacher()) {
            $query->whereHas('lesson', fn($q) => $q->where('teacher_id', $user->id));
        }

        $bookings = $query->upcoming()->paginate(20);

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'student_id' => 'required|exists:users,id',
        ]);

        $lesson = Lesson::findOrFail($validated['lesson_id']);

        // Check availability
        if (!$lesson->isAvailable()) {
            return response()->json([
                'message' => 'This lesson is fully booked'
            ], 422);
        }

        // Check subscription
        $student = $request->user()->children()->findOrFail($validated['student_id']);
        $subscription = $student->subscriptions()->active()->first();

        if (!$subscription || !$subscription->hasLessonsLeft()) {
            return response()->json([
                'message' => 'No active subscription or lessons limit reached'
            ], 422);
        }

        // Create booking
        $booking = Booking::create([
            'lesson_id' => $lesson->id,
            'student_id' => $student->id,
            'booked_by' => $request->user()->id,
            'status' => 'confirmed',
        ]);

        // Increment lessons used
        $subscription->incrementLessonsUsed();

        // Dispatch notification job
        SendLessonBookedNotification::dispatch($booking);

        return response()->json($booking->load('lesson', 'student'), 201);
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('cancel', $booking);

        if (!$booking->lesson->canBeCancelled()) {
            return response()->json([
                'message' => 'Cannot cancel this booking'
            ], 422);
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Refund lesson credit
        $subscription = $booking->student->subscriptions()->active()->first();
        $subscription?->decrement('lessons_used');

        return response()->json(['message' => 'Booking cancelled successfully']);
    }
}