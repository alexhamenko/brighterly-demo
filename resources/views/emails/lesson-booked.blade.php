<x-mail::message>
    # Lesson Booked Successfully!

    @if($recipient === 'parent')
        Great news! A lesson has been booked for **{{ $student->name }}**.
    @else
        You have a new student booking!
    @endif

    ## Lesson Details

    - **Subject:** {{ $lesson->title }}
    - **Teacher:** {{ $teacher->name }}
    - **Date:** {{ $lesson->scheduled_at->format('F j, Y') }}
    - **Time:** {{ $lesson->scheduled_at->format('g:i A') }}
    - **Duration:** {{ $lesson->duration }} minutes

    @if($recipient === 'parent')
        <x-mail::button :url="config('app.url') . '/bookings/' . $booking->id">
            View Booking Details
        </x-mail::button>
    @endif

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>