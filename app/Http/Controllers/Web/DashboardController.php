<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match($user->role) {
            'parent' => $this->parentDashboard($user),
            'teacher' => $this->teacherDashboard($user),
            'student' => $this->studentDashboard($user),
            'admin' => $this->adminDashboard($user),
        };
    }

    private function parentDashboard($user)
    {
        $children = $user->children()
                         ->with('subscriptions')
                         ->get();

        $upcomingBookings = \App\Models\Booking::where('booked_by', $user->id)
                                               ->with(['lesson.teacher', 'student'])
                                               ->whereHas('lesson', function ($q) {
                                                   $q->where('scheduled_at', '>', now());
                                               })
                                               ->where('status', 'confirmed')
                                               ->orderBy('created_at', 'desc')
                                               ->limit(5)
                                               ->get();

        $subscriptions = $user->subscriptions()
                              ->with('student')
                              ->where('status', 'active')
                              ->get();

        return Inertia::render('Dashboard/Parent', [
            'children' => $children,
            'upcomingBookings' => $upcomingBookings,
            'subscriptions' => $subscriptions,
            'stats' => [
                'children' => $children->count(),
                'upcomingLessons' => $upcomingBookings->count(),
                'activePlans' => $subscriptions->where('status', 'active')->count(),
            ],
        ]);
    }

    private function teacherDashboard($user)
    {
        $upcomingLessons = $user->taughtLessons()
                                ->with('bookings.student')
                                ->where('scheduled_at', '>', now())
                                ->where('status', 'scheduled')
                                ->orderBy('scheduled_at')
                                ->limit(10)
                                ->get();

        $stats = [
            'totalLessons' => $user->taughtLessons()->count(),
            'upcomingLessons' => $upcomingLessons->count(),
            'completedLessons' => $user->taughtLessons()
                                       ->where('status', 'completed')
                                       ->count(),
            'totalStudents' => \App\Models\Booking::whereHas('lesson', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })->distinct('student_id')->count(),
        ];

        return Inertia::render('Dashboard/Teacher', [
            'upcomingLessons' => $upcomingLessons,
            'stats' => $stats,
        ]);
    }

    private function studentDashboard($user)
    {
        $upcomingLessons = $user->bookings()
                                ->with('lesson.teacher')
                                ->whereHas('lesson', function ($q) {
                                    $q->where('scheduled_at', '>', now());
                                })
                                ->where('status', 'confirmed')
                                ->orderBy('created_at', 'desc')
                                ->get();

        $completedLessons = $user->bookings()
                                 ->with('lesson.teacher')
                                 ->whereHas('lesson', function ($q) {
                                     $q->where('status', 'completed');
                                 })
                                 ->count();

        return Inertia::render('Dashboard/Student', [
            'upcomingLessons' => $upcomingLessons,
            'stats' => [
                'upcomingLessons' => $upcomingLessons->count(),
                'completedLessons' => $completedLessons,
            ],
        ]);
    }

    private function adminDashboard($user)
    {
        $stats = [
            'totalUsers' => \App\Models\User::count(),
            'totalLessons' => \App\Models\Lesson::count(),
            'totalBookings' => \App\Models\Booking::count(),
            'activeSubscriptions' => \App\Models\Subscription::where('status', 'active')->count(),
        ];

        return Inertia::render('Dashboard/Admin', [
            'stats' => $stats,
        ]);
    }
}