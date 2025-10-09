<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Mail\LessonBooked;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendLessonBookedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;
    public $backoff = [60, 300, 900]; // Retry after 1min, 5min, 15min

    public function __construct(
        public Booking $booking
    ) {}

    public function handle(): void
    {
        $booking = $this->booking->load('lesson.teacher', 'student', 'bookedBy');

        Log::info('Sending lesson booked notification', [
            'booking_id' => $booking->id,
            'lesson_id' => $booking->lesson_id,
        ]);

        // Email to parent
        Mail::to($booking->bookedBy->email)
            ->send(new LessonBooked($booking));

        // Email to teacher
        Mail::to($booking->lesson->teacher->email)
            ->send(new LessonBooked($booking, 'teacher'));

        Log::info('Lesson booked notification sent successfully');
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to send lesson booked notification', [
            'booking_id' => $this->booking->id,
            'error' => $exception->getMessage(),
        ]);
    }
}