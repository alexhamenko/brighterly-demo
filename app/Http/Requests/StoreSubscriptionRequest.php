<?php

namespace App\Http\Requests;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubscriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isParent();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'student_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $student = User::find($value);

                    if (!$student || !$student->isStudent()) {
                        $fail('The selected student is invalid.');
                        return;
                    }

                    // Verify student belongs to parent
                    if ($student->parent_id !== $this->user()->id) {
                        $fail('You can only create subscriptions for your own children.');
                        return;
                    }

                    // Check for existing active subscription
                    $existingSubscription = Subscription::where('student_id', $value)
                        ->where('status', 'active')
                        ->where('ends_at', '>', now())
                        ->exists();

                    if ($existingSubscription) {
                        $fail('This student already has an active subscription.');
                    }
                },
            ],
            'plan' => ['required', Rule::in(['trial', 'basic', 'premium'])],
            'payment_method' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student',
            'student_id.exists' => 'The selected student does not exist',
            'plan.required' => 'Please select a subscription plan',
            'plan.in' => 'Invalid subscription plan selected',
        ];
    }
}
