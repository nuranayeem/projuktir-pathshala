<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBackupSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->hasRole('admin'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'auto_backup_enabled' => 'nullable|boolean',
            'frequency' => 'required|string|in:daily,weekly,monthly',
            'backup_type' => 'required|string|in:db,files,full',
            'auto_cleanup_enabled' => 'nullable|boolean',
            'notification_email' => 'nullable|email|max:255',
            'notify_on_success' => 'nullable|boolean',
            'notify_on_failure' => 'nullable|boolean',
            'dump_binary_path' => 'nullable|string|max:500',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'auto_backup_enabled' => $this->boolean('auto_backup_enabled'),
            'auto_cleanup_enabled' => $this->boolean('auto_cleanup_enabled'),
            'notify_on_success' => $this->boolean('notify_on_success'),
            'notify_on_failure' => $this->boolean('notify_on_failure'),
        ]);
    }
}
