<?php

namespace App\Http\Requests;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'lesson_id' => [
                'required',
                'exists:lessons,id',
                function ($attribute, $value, $fail) {
                    $lesson = Lesson::find($value);

                    if (!$lesson) {
                        $fail('The selected lesson does not exist.');
                        return;
                    }

                    if ($lesson->scheduled_at->isPast()) {
                        $fail('Cannot book a lesson that has already started.');
                        return;
                    }

                    if (!$lesson->isAvailable()) {
                        $fail('This lesson is fully booked.');
                        return;
                    }

                    if ($lesson->status !== 'scheduled') {
                        $fail('This lesson is not available for booking.');
                    }
                },
            ],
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
                        $fail('You can only book lessons for your own children.');
                        return;
                    }

                    // Check if student already has a booking for this lesson
                    $lesson = Lesson::find($this->lesson_id);
                    if ($lesson && $lesson->bookings()->where('student_id', $value)->where('status', 'confirmed')->exists()) {
                        $fail('This student is already booked for this lesson.');
                    }
                },
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'lesson_id.required' => 'Please select a lesson',
            'lesson_id.exists' => 'The selected lesson does not exist',
            'student_id.required' => 'Please select a student',
            'student_id.exists' => 'The selected student does not exist',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Add the authenticated user's ID as booked_by
        $this->merge([
            'booked_by' => $this->user()->id,
            'status' => 'confirmed',
        ]);
    }
}
