<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CertificateTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|string|max:500',
            'layout_data' => 'required|array',
            'is_default' => 'nullable|boolean',
            'page_orientation' => 'nullable|string|in:landscape,portrait',
            'page_width' => 'nullable|numeric|min:50|max:1000',
            'page_height' => 'nullable|numeric|min:50|max:1000',
        ];
    }
}
