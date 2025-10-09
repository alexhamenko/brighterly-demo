<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of subscriptions for the authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Subscription::with(['student', 'user']);

        // Filter subscriptions based on user role
        if ($user->isParent()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isStudent()) {
            $query->where('student_id', $user->id);
        } elseif ($user->isAdmin()) {
            // Admin can see all subscriptions
        } else {
            return response()->json([
                'message' => 'Unauthorized to view subscriptions'
            ], 403);
        }

        // Optional filters
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->active_only) {
            $query->active();
        }

        $subscriptions = $query->orderBy('created_at', 'desc')
                              ->paginate(20);

        return response()->json($subscriptions);
    }

    /**
     * Store a newly created subscription
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($request) {
                    $student = User::find($value);
                    if (!$student || !$student->isStudent()) {
                        $fail('The selected student is invalid.');
                    }
                    // Verify student belongs to parent
                    if ($student->parent_id !== $request->user()->id) {
                        $fail('You can only create subscriptions for your own children.');
                    }
                },
            ],
            'plan' => ['required', Rule::in(['trial', 'basic', 'premium'])],
            'payment_method' => 'nullable|string|max:255',
        ]);

        // Check for existing active subscription
        $existingSubscription = Subscription::where('student_id', $validated['student_id'])
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->first();

        if ($existingSubscription) {
            return response()->json([
                'message' => 'This student already has an active subscription',
                'subscription' => $existingSubscription
            ], 422);
        }

        // Define plan details
        $planDetails = [
            'trial' => [
                'lessons_per_month' => 2,
                'price' => 0,
                'duration_days' => 14,
            ],
            'basic' => [
                'lessons_per_month' => 8,
                'price' => 99.99,
                'duration_days' => 30,
            ],
            'premium' => [
                'lessons_per_month' => 20,
                'price' => 199.99,
                'duration_days' => 30,
            ],
        ];

        $plan = $planDetails[$validated['plan']];

        try {
            $subscription = DB::transaction(function () use ($request, $validated, $plan) {
                return Subscription::create([
                    'user_id' => $request->user()->id,
                    'student_id' => $validated['student_id'],
                    'plan' => $validated['plan'],
                    'status' => 'active',
                    'lessons_per_month' => $plan['lessons_per_month'],
                    'lessons_used' => 0,
                    'price' => $plan['price'],
                    'payment_method' => $validated['payment_method'] ?? null,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays($plan['duration_days']),
                ]);
            });

            return response()->json([
                'message' => 'Subscription created successfully',
                'subscription' => $subscription->load('student')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create subscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified subscription
     */
    public function show(Subscription $subscription)
    {
        $this->authorize('view', $subscription);

        return response()->json(
            $subscription->load(['student', 'user'])
        );
    }

    /**
     * Update the specified subscription
     */
    public function update(Request $request, Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $validated = $request->validate([
            'status' => ['sometimes', Rule::in(['active', 'cancelled', 'expired', 'suspended'])],
            'payment_method' => 'sometimes|nullable|string|max:255',
        ]);

        // If cancelling, set cancelled_at
        if (isset($validated['status']) && $validated['status'] === 'cancelled') {
            $validated['cancelled_at'] = now();
        }

        $subscription->update($validated);

        return response()->json([
            'message' => 'Subscription updated successfully',
            'subscription' => $subscription->fresh()
        ]);
    }

    /**
     * Cancel the subscription
     */
    public function cancel(Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        if ($subscription->status !== 'active') {
            return response()->json([
                'message' => 'Only active subscriptions can be cancelled'
            ], 422);
        }

        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return response()->json([
            'message' => 'Subscription cancelled successfully',
            'subscription' => $subscription->fresh()
        ]);
    }

    /**
     * Get subscription statistics
     */
    public function stats(Request $request)
    {
        $user = $request->user();

        if (!$user->isParent() && !$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = Subscription::query();

        if ($user->isParent()) {
            $query->where('user_id', $user->id);
        }

        $stats = [
            'total' => $query->count(),
            'active' => (clone $query)->where('status', 'active')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            'expired' => (clone $query)->where('status', 'expired')->count(),
            'total_spent' => (clone $query)->where('status', '!=', 'cancelled')->sum('price'),
        ];

        return response()->json($stats);
    }
}
