<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isTeacher() || $this->user()->role === 'admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'subject' => 'required|in:math,algebra,geometry,calculus',
            'grade_level' => 'required|integer|between:1,12',
            'duration' => 'required|integer|in:30,45,60,90',
            'max_students' => 'required|integer|min:1|max:10',
            'price' => 'required|numeric|min:0|max:500',
            'scheduled_at' => 'required|date|after:now',
            'meeting_link' => 'nullable|url|max:500',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a lesson title',
            'description.required' => 'Please describe what students will learn',
            'subject.in' => 'Please select a valid subject',
            'grade_level.between' => 'Grade level must be between 1 and 12',
            'duration.in' => 'Duration must be 30, 45, 60, or 90 minutes',
            'max_students.between' => 'Maximum students must be between 1 and 10',
            'price.min' => 'Price must be at least $0',
            'price.max' => 'Price cannot exceed $500',
            'scheduled_at.after' => 'Lesson must be scheduled in the future',
            'meeting_link.url' => 'Please provide a valid meeting link URL',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Add the authenticated user's ID as teacher_id
        $this->merge([
            'teacher_id' => $this->user()->id,
            'status' => 'scheduled',
        ]);
    }
}
