<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $query = Lesson::with('teacher')
                       ->where('scheduled_at', '>', now())
                       ->where('status', 'scheduled');

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('teacher', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filters
        if ($request->subject) {
            $query->where('subject', $request->subject);
        }

        if ($request->grade_level) {
            $query->where('grade_level', $request->grade_level);
        }

        // Price range filter
        if ($request->price_range) {
            $range = $request->price_range;
            if ($range === '0-25') {
                $query->where('price', '<', 25);
            } elseif ($range === '25-50') {
                $query->whereBetween('price', [25, 50]);
            } elseif ($range === '50-100') {
                $query->whereBetween('price', [50, 100]);
            } elseif ($range === '100+') {
                $query->where('price', '>=', 100);
            }
        }

        // Teacher filter
        if ($request->teacher) {
            $query->where('teacher_id', $request->teacher);
        }

        // Available only
        if ($request->available) {
            $query->whereRaw('
                (SELECT COUNT(*) FROM bookings
                WHERE bookings.lesson_id = lessons.id
                AND bookings.status = "confirmed") < lessons.max_students
            ');
        }

        // Sorting
        $sort = $request->get('sort', 'scheduled_at');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'created_at':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('scheduled_at', 'asc');
        }

        $lessons = $query->paginate(12)
                         ->withQueryString();

        return Inertia::render('Lessons/Index', [
            'lessons' => $lessons,
            'filters' => [
                'subject' => $request->subject,
                'grade_level' => $request->grade_level,
                'available' => $request->boolean('available'),
                'search' => $request->search,
                'price_range' => $request->price_range,
                'teacher' => $request->teacher,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Lesson $lesson)
    {
        $lesson->load([
            'teacher',
            'bookings' => function ($q) {
                $q->where('status', 'confirmed')->with('student');
            }
        ]);

        $user = auth()->user();
        $canBook = false;
        $userChildren = [];

        if ($user && $user->isParent()) {
            $userChildren = $user->children()
                                 ->with('subscriptions')
                                 ->get()
                                 ->map(function ($child) {
                                     $activeSubscription = $child->subscriptions()
                                                                 ->where('status', 'active')
                                                                 ->where('ends_at', '>', now())
                                                                 ->first();

                                     return [
                                         'id' => $child->id,
                                         'name' => $child->name,
                                         'grade_level' => $child->grade_level,
                                         'can_book' => $activeSubscription && $activeSubscription->hasLessonsLeft(),
                                         'subscription' => $activeSubscription,
                                     ];
                                 });

            $canBook = $lesson->isAvailable() && $userChildren->where('can_book', true)->isNotEmpty();
        }

        return Inertia::render('Lessons/Show', [
            'lesson' => $lesson,
            'canBook' => $canBook,
            'userChildren' => $userChildren,
        ]);
    }

    public function create()
    {
        $this->authorize('create', Lesson::class);

        return Inertia::render('Lessons/Create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Lesson::class);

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

        return redirect()->route('lessons.show', $lesson)
                         ->with('success', 'Lesson created successfully!');
    }
}