<?php

namespace App\Http\Requests;

use App\Models\LiveClassAttendance;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:' . implode(',', [
                LiveClassAttendance::STATUS_PRESENT,
                LiveClassAttendance::STATUS_LATE,
                LiveClassAttendance::STATUS_ABSENT,
            ])],
            'notes'  => ['nullable', 'string', 'max:500'],
        ];
    }
}

