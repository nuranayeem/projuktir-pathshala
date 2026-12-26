<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Homepage Setting Request
 *
 * Validates text inputs and uploaded media assets for the homepage landing settings.
 *
 * @package App\Http\Requests\Admin
 */
class UpdateHomepageSettingRequest extends FormRequest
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
            // Theme and Variant Context
            'theme' => ['nullable', 'string', 'max:120'],
            'variant' => ['nullable', 'string', 'max:120'],

            // Hero Section
            'hero.preheading' => ['nullable', 'string', 'max:120'],
            'hero.heading' => ['nullable', 'string', 'max:180'],
            'hero.description' => ['nullable', 'string'],
            'hero.cta_label' => ['nullable', 'string', 'max:80'],
            'hero.cta_url' => ['nullable', 'string', 'max:255'],
            'hero.bg_image' => ['nullable', 'string', 'max:255'],
            'hero.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.image_1' => ['nullable', 'string', 'max:255'],
            'hero.image_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.image_2' => ['nullable', 'string', 'max:255'],
            'hero.image_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.client_image' => ['nullable', 'string', 'max:255'],
            'hero.client_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_1' => ['nullable', 'string', 'max:255'],
            'hero.shape_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_2' => ['nullable', 'string', 'max:255'],
            'hero.shape_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_3' => ['nullable', 'string', 'max:255'],
            'hero.shape_3_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_4' => ['nullable', 'string', 'max:255'],
            'hero.shape_4_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_5' => ['nullable', 'string', 'max:255'],
            'hero.shape_5_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'hero.shape_6' => ['nullable', 'string', 'max:255'],
            'hero.shape_6_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // About Section
            'about.subheading' => ['nullable', 'string', 'max:120'],
            'about.heading' => ['nullable', 'string', 'max:180'],
            'about.description' => ['nullable', 'string'],
            'about.cta_label' => ['nullable', 'string', 'max:80'],
            'about.cta_url' => ['nullable', 'string', 'max:255'],
            'about.author_name' => ['nullable', 'string', 'max:120'],
            'about.author_title' => ['nullable', 'string', 'max:120'],
            'about.image_1' => ['nullable', 'string', 'max:255'],
            'about.image_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'about.image_2' => ['nullable', 'string', 'max:255'],
            'about.image_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'about.image_3' => ['nullable', 'string', 'max:255'],
            'about.image_3_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'about.author_image' => ['nullable', 'string', 'max:255'],
            'about.author_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Category Section
            'category.bg_image' => ['nullable', 'string', 'max:255'],
            'category.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'category.shape_1' => ['nullable', 'string', 'max:255'],
            'category.shape_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Discount Section
            'discount.heading' => ['nullable', 'string', 'max:180'],
            'discount.description' => ['nullable', 'string'],
            'discount.primary_label' => ['nullable', 'string', 'max:80'],
            'discount.primary_url' => ['nullable', 'string', 'max:255'],
            'discount.secondary_label' => ['nullable', 'string', 'max:80'],
            'discount.secondary_url' => ['nullable', 'string', 'max:255'],
            'discount.bg_image' => ['nullable', 'string', 'max:255'],
            'discount.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Features / Why Choose Us Section
            'features.title' => ['nullable', 'string', 'max:120'],
            'features.subtitle' => ['nullable', 'string'],
            'features.description' => ['nullable', 'string'],
            'features.highlight_count' => ['nullable', 'integer', 'min:0'],
            'features.highlight_label' => ['nullable', 'string', 'max:120'],
            'features.items' => ['nullable', 'array'],
            'features.items.*.icon' => ['nullable', 'string', 'max:80'],
            'features.items.*.title' => ['nullable', 'string', 'max:120'],
            'features.items.*.description' => ['nullable', 'string'],
            'features.image_1' => ['nullable', 'string', 'max:255'],
            'features.image_1_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'features.image_2' => ['nullable', 'string', 'max:255'],
            'features.image_2_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],
            'features.image_3' => ['nullable', 'string', 'max:255'],
            'features.image_3_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Team / Instructors Section
            'team.bg_image' => ['nullable', 'string', 'max:255'],
            'team.bg_image_file' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif', 'max:5120'],

            // Testimonial Section
            'testimonial.title' => ['nullable', 'string', 'max:120'],
            'testimonial.subtitle' => ['nullable', 'string'],
            'testimonial.cta_label' => ['nullable', 'string', 'max:80'],
            'testimonial.cta_url' => ['nullable', 'string', 'max:255'],

            // Blog Section
            'blog.title' => ['nullable', 'string', 'max:120'],
            'blog.subtitle' => ['nullable', 'string'],
            'blog.description' => ['nullable', 'string'],

            // CTA / Newsletter Section
            'cta.heading' => ['nullable', 'string', 'max:180'],
            'cta.description' => ['nullable', 'string'],
            'cta.placeholder' => ['nullable', 'string', 'max:120'],
            'cta.button_label' => ['nullable', 'string', 'max:80'],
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
