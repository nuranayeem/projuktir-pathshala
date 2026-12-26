<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('attendance.settings') ?? false;
    }

    public function rules(): array
    {
        return [
            'attendance_enabled'            => ['nullable', 'boolean'],
            'attendance_allowed_time'       => ['required', 'integer', 'min:1', 'max:180'],
            'attendance_delay_time'         => ['required', 'integer', 'min:1', 'max:360'],
            'attendance_instructor_can_edit'=> ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'attendance_allowed_time.required' => 'The allowed attendance time (minutes) is required.',
            'attendance_allowed_time.integer'  => 'Allowed attendance time must be a number of minutes.',
            'attendance_delay_time.required'   => 'The allowed delay time (minutes) is required.',
            'attendance_delay_time.integer'    => 'Allowed delay time must be a number of minutes.',
        ];
    }
}

