<x-mail::message>
# Lesson Cancelled

@if($recipient === 'parent')
We're writing to inform you that a lesson for **{{ $student->name }}** has been cancelled.
@elseif($recipient === 'teacher')
A student booking for your lesson has been cancelled.
@else
Your upcoming lesson has been cancelled.
@endif

## Lesson Details

- **Subject:** {{ $lesson->title }}
- **Teacher:** {{ $teacher->name }}
- **Scheduled:** {{ $lesson->scheduled_at->format('F j, Y \a\t g:i A') }}
- **Duration:** {{ $lesson->duration }} minutes

@if($cancelledBy === 'teacher')
**Cancellation Reason:** The teacher has cancelled this lesson.
@elseif($cancelledBy === 'parent')
**Cancellation Reason:** The parent cancelled this booking.
@else
**Cancellation Reason:** This lesson was cancelled by the system.
@endif

@if($recipient === 'parent' && $refunded)
## Refund Information

Don't worry! A lesson credit has been automatically added back to your subscription. You can use it to book another lesson.

<x-mail::button :url="config('app.url') . '/lessons'">
Browse Available Lessons
</x-mail::button>
@elseif($recipient === 'teacher')
<x-mail::button :url="config('app.url') . '/dashboard'">
View Your Dashboard
</x-mail::button>
@endif

@if($recipient === 'parent')
If you have any questions about this cancellation, please don't hesitate to contact support.
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
