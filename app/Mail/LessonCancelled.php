<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LessonCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $recipient = 'parent',
        public string $cancelledBy = 'system'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Lesson Cancelled - ' . $this->booking->lesson->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.lesson-cancelled',
            with: [
                'booking' => $this->booking,
                'lesson' => $this->booking->lesson,
                'student' => $this->booking->student,
                'teacher' => $this->booking->lesson->teacher,
                'recipient' => $this->recipient,
                'cancelledBy' => $this->cancelledBy,
                'refunded' => true, // Lesson credit was refunded
            ],
        );
    }
}
