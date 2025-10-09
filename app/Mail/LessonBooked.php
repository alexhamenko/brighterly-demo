<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LessonBooked extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $recipient = 'parent'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Lesson Booked - ' . $this->booking->lesson->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.lesson-booked',
            with: [
                'booking' => $this->booking,
                'lesson' => $this->booking->lesson,
                'student' => $this->booking->student,
                'teacher' => $this->booking->lesson->teacher,
                'recipient' => $this->recipient,
            ],
        );
    }
}