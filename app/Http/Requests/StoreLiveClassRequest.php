<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreLiveClassRequest
 *
 * Validates data for creating or updating a live class.
 *
 * @package App\Http\Requests
 */
class StoreLiveClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = $this->user();
        return $user !== null && $user->isApprovedInstructor();
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('scheduled_at') && is_string($this->scheduled_at)) {
            try {
                $parsed = \Carbon\Carbon::parse($this->scheduled_at);
                $this->merge([
                    'scheduled_at' => $parsed->format('Y-m-d H:i:s'),
                ]);
            } catch (\Throwable $e) {
                // leave as is for validator to handle
            }
        }
    }

    public function rules(): array
    {
        return [
            'course_id'        => ['required', 'integer', 'exists:courses,id'],
            'lesson_id'        => ['nullable', 'integer', 'exists:lessons,id'],
            'meeting_provider' => ['nullable', 'string', 'in:custom,zoom,google_meet'],
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'join_url'         => ['required_if:meeting_provider,custom', 'nullable', 'url', 'max:2048'],
            'scheduled_at'     => ['required', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required'    => 'Please select a course.',
            'course_id.exists'      => 'The selected course does not exist.',
            'title.required'        => 'Live class title is required.',
            'join_url.required_if'  => 'A meeting URL is required when using a custom meeting link.',
            'join_url.url'          => 'Please enter a valid meeting URL.',
            'scheduled_at.required' => 'Please select the scheduled date and time.',
            'scheduled_at.date'     => 'Please provide a valid scheduled date and time.',
        ];
    }
}
