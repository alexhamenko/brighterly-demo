<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard data based on user role
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return match($user->role) {
            'parent' => $this->parentDashboard($user),
            'teacher' => $this->teacherDashboard($user),
            'student' => $this->studentDashboard($user),
            'admin' => $this->adminDashboard($user),
            default => response()->json(['message' => 'Invalid user role'], 400),
        };
    }

    /**
     * Parent dashboard data
     */
    private function parentDashboard(User $user)
    {
        $children = $user->children()
            ->with(['subscriptions' => function ($q) {
                $q->where('status', 'active')
                  ->where('ends_at', '>', now());
            }])
            ->get();

        $upcomingBookings = Booking::where('booked_by', $user->id)
            ->with(['lesson.teacher', 'student'])
            ->whereHas('lesson', function ($q) {
                $q->where('scheduled_at', '>', now())
                  ->where('status', 'scheduled');
            })
            ->where('status', 'confirmed')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentBookings = Booking::where('booked_by', $user->id)
            ->with(['lesson.teacher', 'student'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $subscriptions = $user->subscriptions()
            ->with('student')
            ->where('status', 'active')
            ->get();

        $stats = [
            'children' => $children->count(),
            'upcomingLessons' => $upcomingBookings->count(),
            'totalBookings' => Booking::where('booked_by', $user->id)->count(),
            'activeSubscriptions' => $subscriptions->count(),
            'totalSpent' => Subscription::where('user_id', $user->id)
                ->where('status', '!=', 'cancelled')
                ->sum('price'),
        ];

        return response()->json([
            'role' => 'parent',
            'children' => $children,
            'upcomingBookings' => $upcomingBookings,
            'recentBookings' => $recentBookings,
            'subscriptions' => $subscriptions,
            'stats' => $stats,
        ]);
    }

    /**
     * Teacher dashboard data
     */
    private function teacherDashboard(User $user)
    {
        $upcomingLessons = $user->taughtLessons()
            ->with(['bookings' => function ($q) {
                $q->where('status', 'confirmed')->with('student');
            }])
            ->where('scheduled_at', '>', now())
            ->where('status', 'scheduled')
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        $recentLessons = $user->taughtLessons()
            ->with('bookings')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $todayLessons = $user->taughtLessons()
            ->with(['bookings' => function ($q) {
                $q->where('status', 'confirmed')->with('student');
            }])
            ->whereDate('scheduled_at', today())
            ->where('status', 'scheduled')
            ->orderBy('scheduled_at')
            ->get();

        $stats = [
            'totalLessons' => $user->taughtLessons()->count(),
            'upcomingLessons' => $upcomingLessons->count(),
            'todayLessons' => $todayLessons->count(),
            'completedLessons' => $user->taughtLessons()
                ->where('status', 'completed')
                ->count(),
            'totalStudents' => Booking::whereHas('lesson', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })
                ->distinct('student_id')
                ->count(),
            'totalEarnings' => $user->taughtLessons()
                ->whereHas('bookings', function ($q) {
                    $q->where('status', 'confirmed');
                })
                ->get()
                ->sum(function ($lesson) {
                    return $lesson->price * $lesson->bookings()->where('status', 'confirmed')->count();
                }),
        ];

        return response()->json([
            'role' => 'teacher',
            'upcomingLessons' => $upcomingLessons,
            'recentLessons' => $recentLessons,
            'todayLessons' => $todayLessons,
            'stats' => $stats,
        ]);
    }

    /**
     * Student dashboard data
     */
    private function studentDashboard(User $user)
    {
        $upcomingLessons = $user->bookings()
            ->with('lesson.teacher')
            ->whereHas('lesson', function ($q) {
                $q->where('scheduled_at', '>', now())
                  ->where('status', 'scheduled');
            })
            ->where('status', 'confirmed')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentLessons = $user->bookings()
            ->with('lesson.teacher')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $todayLessons = $user->bookings()
            ->with('lesson.teacher')
            ->whereHas('lesson', function ($q) {
                $q->whereDate('scheduled_at', today())
                  ->where('status', 'scheduled');
            })
            ->where('status', 'confirmed')
            ->get();

        $completedLessons = $user->bookings()
            ->whereHas('lesson', function ($q) {
                $q->where('status', 'completed');
            })
            ->count();

        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->first();

        $stats = [
            'upcomingLessons' => $upcomingLessons->count(),
            'todayLessons' => $todayLessons->count(),
            'completedLessons' => $completedLessons,
            'totalBookings' => $user->bookings()->count(),
            'hasActiveSubscription' => $subscription !== null,
            'lessonsRemaining' => $subscription
                ? ($subscription->lessons_per_month - $subscription->lessons_used)
                : 0,
        ];

        return response()->json([
            'role' => 'student',
            'upcomingLessons' => $upcomingLessons,
            'recentLessons' => $recentLessons,
            'todayLessons' => $todayLessons,
            'subscription' => $subscription,
            'stats' => $stats,
        ]);
    }

    /**
     * Admin dashboard data
     */
    private function adminDashboard(User $user)
    {
        $stats = [
            'totalUsers' => User::count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'parents' => User::where('role', 'parent')->count(),
            'students' => User::where('role', 'student')->count(),
            'totalLessons' => Lesson::count(),
            'upcomingLessons' => Lesson::where('scheduled_at', '>', now())
                ->where('status', 'scheduled')
                ->count(),
            'completedLessons' => Lesson::where('status', 'completed')->count(),
            'totalBookings' => Booking::count(),
            'confirmedBookings' => Booking::where('status', 'confirmed')->count(),
            'cancelledBookings' => Booking::where('status', 'cancelled')->count(),
            'activeSubscriptions' => Subscription::where('status', 'active')
                ->where('ends_at', '>', now())
                ->count(),
            'totalRevenue' => Subscription::where('status', '!=', 'cancelled')
                ->sum('price'),
        ];

        // Recent activity
        $recentLessons = Lesson::with('teacher')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentBookings = Booking::with(['lesson', 'student', 'bookedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Growth trends (last 30 days)
        $trends = [
            'newUsers' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'newLessons' => Lesson::where('created_at', '>=', now()->subDays(30))->count(),
            'newBookings' => Booking::where('created_at', '>=', now()->subDays(30))->count(),
            'newSubscriptions' => Subscription::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return response()->json([
            'role' => 'admin',
            'stats' => $stats,
            'trends' => $trends,
            'recentActivity' => [
                'lessons' => $recentLessons,
                'bookings' => $recentBookings,
                'users' => $recentUsers,
            ],
        ]);
    }
}
