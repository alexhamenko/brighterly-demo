<x-mail::message>
# New Lesson Scheduled!

@if($recipient === 'teacher')
Congratulations! Your new lesson has been created and is now visible to students.
@else
A new lesson has been added to the schedule.
@endif

## Lesson Details

- **Subject:** {{ $lesson->title }}
- **Teacher:** {{ $lesson->teacher->name }}
- **Grade Level:** Grade {{ $lesson->grade_level }}
- **Scheduled:** {{ $lesson->scheduled_at->format('F j, Y \a\t g:i A') }}
- **Duration:** {{ $lesson->duration }} minutes
- **Max Students:** {{ $lesson->max_students }}
- **Price:** ${{ number_format($lesson->price, 2) }}

@if($lesson->meeting_link)
- **Meeting Link:** [Join Lesson]({{ $lesson->meeting_link }})
@endif

## Description

{{ $lesson->description }}

@if($recipient === 'teacher')
## Next Steps

- Make sure to add a meeting link before the lesson starts if you haven't already
- Review your lesson materials
- Be online 5-10 minutes before the scheduled time
- Check your email for booking notifications

<x-mail::button :url="config('app.url') . '/lessons/' . $lesson->id">
View Lesson Details
</x-mail::button>

**Tip:** Share this lesson with your students or let parents know about it to get bookings!
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
