<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Http\Resources\LessonResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LessonController extends Controller
{
    public function index()
    {
        // Практика з Redis caching
        $lessons = Cache::remember('lessons.all', 3600, function () {
            return Lesson::with('teacher')->paginate(20);
        });

        return LessonResource::collection($lessons);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'teacher_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date',
        ]);

        $lesson = Lesson::create($validated);

        // Практика з Queues - відправка notification
        \App\Jobs\SendLessonNotification::dispatch($lesson);

        return new LessonResource($lesson);
    }
}