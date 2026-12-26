<?php

namespace App\Services;

use App\Models\FrontendSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Homepage Setting Service
 *
 * Handles processing, file uploads, storage management, and saving of homepage frontend settings.
 *
 * @package App\Services
 */
class HomepageSettingService
{
    /**
     * Map of sections and their associated image file inputs to storage keys.
     *
     * @var array<string, array<string>>
     */
    protected array $sectionImageFields = [
        'hero' => [
            'bg_image',
            'image_1',
            'image_2',
            'client_image',
            'shape_1',
            'shape_2',
            'shape_3',
            'shape_4',
            'shape_5',
            'shape_6',
        ],
        'about' => [
            'image_1',
            'image_2',
            'image_3',
            'author_image',
        ],
        'category' => [
            'bg_image',
            'shape_1',
        ],
        'discount' => [
            'bg_image',
        ],
        'features' => [
            'image_1',
            'image_2',
            'image_3',
        ],
        'team' => [
            'bg_image',
        ],
        'cta' => [
            'bg_image',
            'shape_1',
            'shape_2',
            'shape_3',
        ],
    ];

    /**
     * Get baseline default content and assets for the standard default theme.
     *
     * @return array<string, array>
     */
    public function getDefaultThemeDefaults(): array
    {
        return [
            'hero' => [
                'preheading' => 'Start Learning Today',
                'heading' => 'Learn without limits from top instructors',
                'description' => 'Join thousands of learners advancing their skills with curated courses, hands-on projects, and expert mentorship.',
                'cta_label' => 'Browse Courses',
                'cta_url' => '/courses',
                'bg_image' => 'assets/front/img/home-1/hero/hero-bg.jpg',
                'image_1' => 'assets/front/img/home-1/hero/hero-01.png',
                'image_2' => 'assets/front/img/home-1/hero/hero-02.png',
                'client_image' => 'assets/front/img/home-1/hero/client-img.png',
                'shape_1' => 'assets/front/img/home-1/hero/shape-01.png',
                'shape_2' => 'assets/front/img/home-1/hero/shape-02.png',
                'shape_3' => 'assets/front/img/home-1/hero/shape-03.png',
                'shape_4' => 'assets/front/img/home-1/hero/shape-04.png',
                'shape_5' => 'assets/front/img/home-1/hero/shape-05.png',
            ],
            'about' => [
                'subheading' => 'About Us',
                'heading' => 'Transforming Learning Into Lasting Impact',
                'description' => 'We partner with expert instructors to create immersive learning pathways that deliver measurable results.',
                'cta_label' => 'Explore More',
                'cta_url' => '/about',
                'author_name' => 'Ronald Richards',
                'author_title' => 'Co-Founder',
                'image_1' => 'assets/front/img/home-1/about/about-01.png',
                'image_2' => 'assets/front/img/home-1/about/about-02.png',
                'image_3' => 'assets/front/img/home-1/about/about-03.png',
                'author_image' => 'assets/front/img/home-1/about/client-01.png',
            ],
            'category' => [
                'bg_image' => 'assets/front/img/home-1/category/category-bg.jpg',
                'shape_1' => 'assets/front/img/home-1/category/shape-01.png',
            ],
            'discount' => [
                'heading' => 'Act Fast: 50% Off for the First 50 Students!',
                'description' => 'The ability to learn at my own pace was a game-changer for me.',
                'primary_label' => 'Get Started Now',
                'primary_url' => '/register',
                'secondary_label' => 'Become An Instructor',
                'secondary_url' => '/instructor/register',
                'bg_image' => 'assets/front/img/home-1/discount/bg-img.jpg',
            ],
            'features' => [
                'title' => 'Why Choose Us',
                'subtitle' => 'Learning That Aligns With Your Personal Goals.',
                'description' => 'Unlock your full potential with education tailored to your personal aspirations. Learn, grow, and achieve success.',
                'highlight_count' => 92,
                'highlight_label' => 'Customizable Courses.',
                'image_1' => 'assets/front/img/home-1/choose-us/choose-1.png',
                'image_2' => 'assets/front/img/home-1/choose-us/choose-2.png',
                'image_3' => 'assets/front/img/home-1/choose-us/choose-3.png',
                'items' => [
                    ['icon' => 'fa-solid fa-graduation-cap', 'title' => 'Expert Instruction', 'description' => 'Learn directly from industry leaders.'],
                    ['icon' => 'fa-solid fa-laptop-code', 'title' => 'Interactive Projects', 'description' => 'Build hands-on portfolios.'],
                    ['icon' => 'fa-solid fa-certificate', 'title' => 'Verified Certificates', 'description' => 'Showcase your skills to employers.'],
                ],
            ],
            'team' => [
                'bg_image' => 'assets/front/img/home-1/team/team-bg.jpg',
            ],
            'testimonial' => [
                'title' => 'Testimonials',
                'subtitle' => 'What Our Learners Say',
                'cta_label' => 'View All Reviews',
                'cta_url' => '/reviews',
            ],
            'blog' => [
                'title' => 'Latest Articles',
                'subtitle' => 'Explore Our Recent Posts',
                'description' => 'Stay updated with education trends and platform announcements.',
            ],
            'cta' => [
                'heading' => 'Join our newsletter, spam-free.',
                'description' => 'Get curated learning tips, course launches, and exclusive offers delivered to your inbox.',
                'placeholder' => 'Enter your email',
                'button_label' => 'Subscribe Now',
                'bg_image' => 'assets/front/img/home-1/cta/cta-bg.jpg',
                'shape_1' => 'assets/front/img/home-1/cta/shape-01.png',
                'shape_2' => 'assets/front/img/home-1/cta/shape-02.png',
                'shape_3' => 'assets/front/img/home-1/cta/shape-03.png',
            ],
        ];
    }

    /**
     * Get baseline default content and assets scoped by theme and variant.
     *
     * @param string|null $theme
     * @param string|null $variant
     * @return array<string, array>
     */
    public function getDefaultsFor(?string $theme = null, ?string $variant = null): array
    {
        $themeSlug = ($theme === null || $theme === '' || $theme === 'default') ? 'default' : $theme;
        $variant = empty($variant) ? 'index' : $variant;

        $sections = [
            'hero',
            'about',
            'category',
            'discount',
            'features',
            'team',
            'testimonial',
            'blog',
            'cta',
        ];

        $results = [];

        $themeService = app(ThemeService::class);
        $themeMeta = $themeService->getThemeMeta($themeSlug);
        $themeVariants = $themeMeta['variants'] ?? [];

        // Find variant content in theme.json
        $variantDefaults = [];
        foreach ($themeVariants as $v) {
            if (($v['file'] ?? null) === $variant && isset($v['content']) && is_array($v['content'])) {
                $variantDefaults = $v['content'];
                break;
            }
        }
        if (empty($variantDefaults) && isset($themeMeta['content']) && is_array($themeMeta['content'])) {
            $variantDefaults = $themeMeta['content'];
        }

        $fallbackDefaults = $this->getDefaultThemeDefaults();

        foreach ($sections as $section) {
            $results[$section] = $variantDefaults[$section] ?? ($themeSlug === 'default' ? ($fallbackDefaults[$section] ?? []) : []);
        }

        return $results;
    }

    /**
     * Get settings for all 9 sections scoped by theme and variant,
     * merging defaults with saved database overrides.
     *
     * @param string|null $theme
     * @param string|null $variant
     * @return array<string, array>
     */
    public function getSettingsFor(?string $theme = null, ?string $variant = null): array
    {
        $themeSlug = ($theme === null || $theme === '' || $theme === 'default') ? 'default' : $theme;
        $variant = empty($variant) ? 'index' : $variant;

        $sections = [
            'hero',
            'about',
            'category',
            'discount',
            'features',
            'team',
            'testimonial',
            'blog',
            'cta',
        ];

        $defaults = $this->getDefaultsFor($themeSlug, $variant);
        $results = [];

        foreach ($sections as $section) {
            $sectionDefaults = $defaults[$section] ?? [];

            // Legacy / base global override
            $savedGlobalSettings = ($themeSlug === 'default' && $variant === 'index')
                ? FrontendSetting::getValue('pages.home.' . $section, [])
                : [];
            $filteredGlobal = is_array($savedGlobalSettings) ? array_filter($savedGlobalSettings, fn($v) => $v !== null && $v !== '') : [];

            // Theme-level override (e.g. pages.themes.eduna.hero or pages.themes.default.hero)
            $savedThemeSettings = FrontendSetting::getValue("pages.themes.{$themeSlug}.{$section}", []);
            $filteredTheme = is_array($savedThemeSettings) ? array_filter($savedThemeSettings, fn($v) => $v !== null && $v !== '') : [];

            // Variant-level override (e.g. pages.themes.default.mentora.hero or pages.themes.eduna.index-2.hero)
            $savedVariantSettings = FrontendSetting::getValue("pages.themes.{$themeSlug}.{$variant}.{$section}", []);
            $filteredVariant = is_array($savedVariantSettings) ? array_filter($savedVariantSettings, fn($v) => $v !== null && $v !== '') : [];

            $results[$section] = array_merge($sectionDefaults, $filteredGlobal, $filteredTheme, $filteredVariant);
        }

        return $results;
    }

    /**
     * Save all homepage settings from the request.
     *
     * @param Request $request
     * @return array{theme: string, variant: string}
     */
    public function saveSettings(Request $request): array
    {
        $allValidated = $request->all();
        $rawTheme = $request->input('theme');
        $themeSlug = ($rawTheme === null || $rawTheme === '' || $rawTheme === 'default') ? 'default' : $rawTheme;
        $variant = $request->input('variant', 'index') ?: 'index';

        $storageFolder = "themes/{$themeSlug}/{$variant}";
        $keyPrefix = "pages.themes.{$themeSlug}.{$variant}.";

        $sections = [
            'hero',
            'about',
            'category',
            'discount',
            'features',
            'team',
            'testimonial',
            'blog',
            'cta',
        ];

        foreach ($sections as $section) {
            $sectionData = $allValidated[$section] ?? [];
            $existingData = FrontendSetting::getValue($keyPrefix . $section, []);
            if (empty($existingData) && $themeSlug === 'default' && $variant === 'index') {
                $existingData = FrontendSetting::getValue('pages.home.' . $section, []);
            }

            // Process image fields if this section has configurable images
            if (isset($this->sectionImageFields[$section])) {
                foreach ($this->sectionImageFields[$section] as $field) {
                    $fileKey = "{$section}.{$field}_file";
                    $textKey = "{$section}.{$field}";
                    $removeKey = "{$section}.{$field}_remove";

                    // Check if remove/reset was requested
                    if ($request->boolean($removeKey)) {
                        $this->deleteOldMedia($existingData[$field] ?? null);
                        $sectionData[$field] = null;
                        continue;
                    }

                    // Check if a new file is uploaded
                    if ($request->hasFile($fileKey) && $request->file($fileKey)->isValid()) {
                        $file = $request->file($fileKey);
                        $this->deleteOldMedia($existingData[$field] ?? null);

                        $storedPath = $file->store($storageFolder, 'public');
                        $sectionData[$field] = 'storage/' . $storedPath;
                    } else {
                        // Preserve existing image if no new file is uploaded
                        $sectionData[$field] = $request->input($textKey, $existingData[$field] ?? null);
                    }

                    // Unset the temporary file input key from array
                    unset($sectionData["{$field}_file"], $sectionData["{$field}_remove"]);
                }
            }

            // If features section, sanitize items array
            if ($section === 'features' && isset($sectionData['items']) && is_array($sectionData['items'])) {
                $sectionData['items'] = collect($sectionData['items'])
                    ->filter(fn($item) => filled($item['title'] ?? null) || filled($item['description'] ?? null))
                    ->values()
                    ->all();
            }

            FrontendSetting::setValue($keyPrefix . $section, $sectionData);

            if ($themeSlug === 'default' && $variant === 'index') {
                FrontendSetting::setValue('pages.home.' . $section, $sectionData);
            }
        }

        return [
            'theme' => $themeSlug,
            'variant' => $variant,
        ];
    }

    /**
     * Delete an old stored media file from public disk if applicable.
     *
     * @param string|null $path
     * @return void
     */
    protected function deleteOldMedia(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, 'assets/') || Str::startsWith($path, 'themes/')) {
            return;
        }

        $normalized = ltrim(str_replace(['storage/', 'public/'], '', $path), '/');

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
