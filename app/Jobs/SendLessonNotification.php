<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Mail\LessonScheduled;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendLessonNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3; // Кількість спроб
    public $timeout = 30; // Timeout в секундах

    public function __construct(
        public Lesson $lesson
    ) {}

    public function handle(): void
    {
        Log::info('Sending lesson notification', ['lesson_id' => $this->lesson->id]);

        Mail::to($this->lesson->student_email)
            ->send(new LessonScheduled($this->lesson));
    }

    public function failed(\Throwable $exception): void
    {
        // Обробка failed job
        Log::error('Failed to send lesson notification', [
            'lesson_id' => $this->lesson->id,
            'error' => $exception->getMessage()
        ]);
    }
}