<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Mail\LessonCancelled;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendLessonCancelledNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;
    public $backoff = [60, 300, 900]; // Retry after 1min, 5min, 15min

    public function __construct(
        public Booking $booking,
        public string $cancelledBy = 'system' // 'teacher', 'parent', or 'system'
    ) {}

    public function handle(): void
    {
        $booking = $this->booking->load('lesson.teacher', 'student', 'bookedBy');

        Log::info('Sending lesson cancelled notification', [
            'booking_id' => $booking->id,
            'lesson_id' => $booking->lesson_id,
            'cancelled_by' => $this->cancelledBy,
        ]);

        // Email to parent who booked the lesson
        Mail::to($booking->bookedBy->email)
            ->send(new LessonCancelled($booking, 'parent', $this->cancelledBy));

        // Email to teacher
        Mail::to($booking->lesson->teacher->email)
            ->send(new LessonCancelled($booking, 'teacher', $this->cancelledBy));

        // If student has a different email, notify them too
        if ($booking->student->email !== $booking->bookedBy->email) {
            Mail::to($booking->student->email)
                ->send(new LessonCancelled($booking, 'student', $this->cancelledBy));
        }

        Log::info('Lesson cancelled notification sent successfully');
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to send lesson cancelled notification', [
            'booking_id' => $this->booking->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
