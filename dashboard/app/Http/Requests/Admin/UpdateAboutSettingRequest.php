<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update About Setting Request
 *
 * Validates text inputs and uploaded media assets for the About page settings.
 *
 * @package App\Http\Requests\Admin
 */
class UpdateAboutSettingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Hero / About Us Main Section
            'hero.subheading' => ['nullable', 'string', 'max:120'],
            'hero.heading' => ['nullable', 'string', 'max:180'],
            'hero.description' => ['nullable', 'string'],
            'hero.cta_label' => ['nullable', 'string', 'max:80'],
            'hero.cta_url' => ['nullable', 'string', 'max:255'],
            'hero.author_name' => ['nullable', 'string', 'max:120'],
            'hero.author_title' => ['nullable', 'string', 'max:120'],
            'hero.image_1' => ['nullable', 'string', 'max:255'],
            'hero.image_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.image_2' => ['nullable', 'string', 'max:255'],
            'hero.image_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.image_3' => ['nullable', 'string', 'max:255'],
            'hero.image_3_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.author_image' => ['nullable', 'string', 'max:255'],
            'hero.author_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Features Section
            'features.title' => ['nullable', 'string', 'max:120'],
            'features.subtitle' => ['nullable', 'string', 'max:180'],
            'features.description' => ['nullable', 'string'],
            'features.items' => ['nullable', 'array'],
            'features.items.*.icon' => ['nullable', 'string', 'max:80'],
            'features.items.*.text' => ['nullable', 'string'],

            // Highlights
            'highlights.left' => ['nullable', 'array'],
            'highlights.left.*.icon' => ['nullable', 'string', 'max:80'],
            'highlights.left.*.count' => ['nullable'],
            'highlights.left.*.label' => ['nullable', 'string', 'max:120'],
            'highlights.right' => ['nullable', 'array'],
            'highlights.right.*.icon' => ['nullable', 'string', 'max:80'],
            'highlights.right.*.count' => ['nullable'],
            'highlights.right.*.label' => ['nullable', 'string', 'max:120'],

            // Category Background
            'category.bg_image' => ['nullable', 'string', 'max:255'],
            'category.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // CTA Section
            'cta.heading' => ['nullable', 'string', 'max:180'],
            'cta.description' => ['nullable', 'string'],
            'cta.primary_label' => ['nullable', 'string', 'max:80'],
            'cta.primary_url' => ['nullable', 'string', 'max:255'],
            'cta.secondary_label' => ['nullable', 'string', 'max:80'],
            'cta.secondary_url' => ['nullable', 'string', 'max:255'],
            'cta.bg_image' => ['nullable', 'string', 'max:255'],
            'cta.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'cta.shape_1' => ['nullable', 'string', 'max:255'],
            'cta.shape_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'cta.shape_2' => ['nullable', 'string', 'max:255'],
            'cta.shape_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'cta.shape_3' => ['nullable', 'string', 'max:255'],
            'cta.shape_3_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
        ];
    }
}
