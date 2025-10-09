<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $lesson = $this->route('lesson');

        return $this->user() && (
            $this->user()->id === $lesson->teacher_id ||
            $this->user()->role === 'admin'
        );
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:2000',
            'subject' => 'sometimes|in:math,algebra,geometry,calculus',
            'grade_level' => 'sometimes|integer|between:1,12',
            'duration' => 'sometimes|integer|in:30,45,60,90',
            'max_students' => 'sometimes|integer|min:1|max:10',
            'price' => 'sometimes|numeric|min:0|max:500',
            'scheduled_at' => 'sometimes|date|after:now',
            'meeting_link' => 'nullable|url|max:500',
            'notes' => 'nullable|string|max:1000',
            'status' => 'sometimes|in:scheduled,ongoing,completed,cancelled',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.max' => 'Lesson title cannot exceed 255 characters',
            'description.max' => 'Description cannot exceed 2000 characters',
            'subject.in' => 'Please select a valid subject',
            'grade_level.between' => 'Grade level must be between 1 and 12',
            'duration.in' => 'Duration must be 30, 45, 60, or 90 minutes',
            'max_students.between' => 'Maximum students must be between 1 and 10',
            'price.min' => 'Price must be at least $0',
            'price.max' => 'Price cannot exceed $500',
            'scheduled_at.after' => 'Lesson must be scheduled in the future',
            'meeting_link.url' => 'Please provide a valid meeting link URL',
            'status.in' => 'Invalid lesson status',
        ];
    }
}
