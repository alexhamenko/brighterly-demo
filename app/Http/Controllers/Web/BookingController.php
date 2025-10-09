<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lesson;
use App\Jobs\SendLessonBookedNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;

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

        $bookings = $query->orderBy('created_at', 'desc')
                          ->paginate(15);

        return Inertia::render('Bookings/Index', [
            'bookings' => $bookings,
        ]);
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
            return back()->with('error', 'This lesson is fully booked.');
        }

        // Verify student belongs to parent
        $student = $request->user()->children()->findOrFail($validated['student_id']);

        // Check subscription
        $subscription = $student->subscriptions()
                                ->where('status', 'active')
                                ->where('ends_at', '>', now())
                                ->first();

        if (!$subscription || !$subscription->hasLessonsLeft()) {
            return back()->with('error', 'No active subscription or lessons limit reached.');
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

        // Dispatch notification
        SendLessonBookedNotification::dispatch($booking);

        return redirect()->route('bookings.index')
                         ->with('success', 'Lesson booked successfully!');
    }

    public function show(Booking $booking)
    {
        $user = request()->user();

        // Authorization check
        if (!$user->isAdmin() &&
            $booking->booked_by !== $user->id &&
            $booking->student_id !== $user->id &&
            $booking->lesson->teacher_id !== $user->id) {
            abort(403, 'Unauthorized to view this booking.');
        }

        $booking->load(['lesson.teacher', 'student', 'bookedBy']);

        $canCancel = $user->can('cancel', $booking) && $booking->lesson->canBeCancelled();

        return Inertia::render('Bookings/Show', [
            'booking' => $booking,
            'canCancel' => $canCancel,
        ]);
    }

    public function destroy(Booking $booking)
    {
        $this->authorize('cancel', $booking);

        if (!$booking->lesson->canBeCancelled()) {
            return back()->with('error', 'Cannot cancel this booking.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Refund lesson credit
        $subscription = $booking->student->subscriptions()
                                         ->where('status', 'active')
                                         ->first();

        $subscription?->decrement('lessons_used');

        return back()->with('success', 'Booking cancelled successfully.');
    }
}