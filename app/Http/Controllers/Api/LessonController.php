<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Http\Resources\LessonResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'lessons.' . md5(json_encode($request->all()));

        $lessons = Cache::remember($cacheKey, 300, function () use ($request) {
            $query = Lesson::with('teacher')
                           ->when($request->subject, fn($q) => $q->where('subject', $request->subject))
                           ->when($request->grade_level, fn($q) => $q->where('grade_level', $request->grade_level))
                           ->when($request->available, fn($q) => $q->available())
                           ->upcoming();

            return $query->paginate(20);
        });

        return LessonResource::collection($lessons);
    }

    public function show(Lesson $lesson)
    {
        $lesson->load('teacher', 'bookings.student');
        return new LessonResource($lesson);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subject' => 'required|in:math,algebra,geometry,calculus',
            'grade_level' => 'required|integer|between:1,12',
            'duration' => 'required|integer|in:30,45,60,90',
            'max_students' => 'required|integer|min:1|max:10',
            'price' => 'required|numeric|min:0',
            'scheduled_at' => 'required|date|after:now',
            'meeting_link' => 'nullable|url',
        ]);

        $lesson = $request->user()->taughtLessons()->create($validated);

        // Clear cache
        Cache::tags(['lessons'])->flush();

        return new LessonResource($lesson);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'scheduled_at' => 'sometimes|date|after:now',
            'status' => 'sometimes|in:scheduled,ongoing,completed,cancelled',
        ]);

        $lesson->update($validated);

        Cache::tags(['lessons'])->flush();

        return new LessonResource($lesson);
    }

    public function destroy(Lesson $lesson)
    {
        $this->authorize('delete', $lesson);

        if (!$lesson->canBeCancelled()) {
            return response()->json([
                'message' => 'Cannot cancel this lesson'
            ], 422);
        }

        $lesson->update(['status' => 'cancelled']);

        // Notify all bookings
        foreach ($lesson->bookings as $booking) {
            \App\Jobs\SendLessonCancelledNotification::dispatch($booking);
        }

        return response()->json(['message' => 'Lesson cancelled successfully']);
    }
}