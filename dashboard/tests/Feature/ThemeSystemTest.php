<?php

namespace Tests\Feature;

use App\Models\FrontendSetting;
use App\Services\ThemeService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ThemeSystemTest extends TestCase
{
    protected ThemeService $themeService;

    protected function setUp(): void
    {
        parent::setUp();

        // Create isolated test table in in-memory test database
        Schema::dropIfExists('frontend_settings');
        Schema::create('frontend_settings', function ($table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        $this->themeService = app(ThemeService::class);
        $this->themeService->clearCache();
    }

    protected function tearDown(): void
    {
        $this->themeService->clearCache();
        Schema::dropIfExists('frontend_settings');
        parent::tearDown();
    }

    public function test_it_returns_null_when_no_theme_is_active(): void
    {
        $this->assertNull($this->themeService->getActiveTheme());
        $this->assertFalse($this->themeService->isThemeActive());
        $this->assertEquals('frontend.default.home.index', $this->themeService->resolveHomeView());
    }

    public function test_it_resolves_home_view_correctly_when_theme_is_active(): void
    {
        // Mock the theme.json existence and template structure
        $tempThemePath = resource_path('views/frontend/test_theme');
        File::ensureDirectoryExists($tempThemePath . '/home');
        File::put($tempThemePath . '/theme.json', json_encode([
            'name' => 'Test Theme',
            'slug' => 'test_theme',
            'variants' => [['file' => 'index', 'label' => 'Standard']]
        ]));
        File::put($tempThemePath . '/home/index.blade.php', 'Test content');

        try {
            $this->themeService->clearCache();
            FrontendSetting::setValue('homepage.active_theme', 'test_theme');
            FrontendSetting::setValue('homepage.active_variant', 'index');

            $this->assertEquals('test_theme', $this->themeService->getActiveTheme());
            $this->assertTrue($this->themeService->isThemeActive());
            $this->assertEquals('frontend.test_theme.home.index', $this->themeService->resolveHomeView());
        } finally {
            File::deleteDirectory($tempThemePath);
            $this->themeService->clearCache();
        }
    }

    public function test_it_falls_back_to_default_home_if_theme_view_does_not_exist(): void
    {
        FrontendSetting::setValue('homepage.active_theme', 'non_existent_theme');
        FrontendSetting::setValue('homepage.active_variant', 'index');

        $this->assertNull($this->themeService->getActiveTheme());
        $this->assertEquals('frontend.default.home.index', $this->themeService->resolveHomeView());
    }

    public function test_helper_functions_return_correct_values(): void
    {
        $tempThemePath = resource_path('views/frontend/test_theme');
        File::ensureDirectoryExists($tempThemePath);
        File::put($tempThemePath . '/theme.json', json_encode([
            'name' => 'Test Theme',
            'slug' => 'test_theme'
        ]));

        try {
            $this->themeService->clearCache();
            FrontendSetting::setValue('homepage.active_theme', 'test_theme');
            FrontendSetting::setValue('homepage.active_variant', 'index-2');

            $this->assertEquals('test_theme', active_theme());
            $this->assertEquals('index-2', active_variant());
            $this->assertStringContainsString('/themes/test_theme/css/main.css', theme_asset('css/main.css'));
        } finally {
            File::deleteDirectory($tempThemePath);
            $this->themeService->clearCache();
        }
    }

    public function test_eduna_home_variants_resolve_from_home_directory(): void
    {
        $tempThemePath = resource_path('views/frontend/eduna');
        File::ensureDirectoryExists($tempThemePath . '/home');
        File::put($tempThemePath . '/theme.json', json_encode([
            'name' => 'Eduna Theme',
            'slug' => 'eduna',
            'variants' => [
                ['file' => 'index', 'label' => 'Standard'],
                ['file' => 'index-2', 'label' => 'Variant 2']
            ]
        ]));
        File::put($tempThemePath . '/home/index.blade.php', 'Eduna Home Index');
        File::put($tempThemePath . '/home/index-2.blade.php', 'Eduna Home Index 2');

        try {
            $this->themeService->clearCache();
            FrontendSetting::setValue('homepage.active_theme', 'eduna');
            FrontendSetting::setValue('homepage.eduna_activated_at', time());
            FrontendSetting::setValue('homepage.active_variant', 'index');
            $this->assertEquals('frontend.eduna.home.index', $this->themeService->resolveHomeView());

            FrontendSetting::setValue('homepage.active_variant', 'index-2');
            $this->assertEquals('frontend.eduna.home.index-2', $this->themeService->resolveHomeView());
        } finally {
            File::deleteDirectory($tempThemePath);
            $this->themeService->clearCache();
        }
    }

    public function test_eduna_view_resolution_and_layout_styles(): void
    {
        $tempThemePath = resource_path('views/frontend/eduna');
        File::ensureDirectoryExists($tempThemePath . '/courses');
        File::ensureDirectoryExists($tempThemePath . '/layouts');
        File::put($tempThemePath . '/theme.json', json_encode([
            'name' => 'Eduna Theme',
            'slug' => 'eduna',
            'css' => ['themes/eduna/css/bootstrap.min.css', 'themes/eduna/css/main.css'],
            'js' => ['themes/eduna/js/jquery-3.7.1.min.js']
        ]));
        File::put($tempThemePath . '/courses/index.blade.php', 'Courses Index');
        File::put($tempThemePath . '/layouts/app.blade.php', 'App Layout');

        try {
            $this->themeService->clearCache();
            FrontendSetting::setValue('homepage.active_theme', 'eduna');
            FrontendSetting::setValue('homepage.eduna_activated_at', time());

            $this->assertEquals('frontend.eduna.courses.index', theme_view_name('courses.index'));
            $this->assertEquals('frontend.eduna.layouts.app', theme_view_name('layouts.app'));

            $styles = theme_styles('eduna');
            $this->assertStringContainsString('themes/eduna/css/bootstrap.min.css', $styles);
            $this->assertStringContainsString('themes/eduna/css/main.css', $styles);

            $scripts = theme_scripts('eduna');
            $this->assertStringContainsString('themes/eduna/js/jquery-3.7.1.min.js', $scripts);
        } finally {
            File::deleteDirectory($tempThemePath);
            $this->themeService->clearCache();
        }
    }

    public function test_default_theme_edtechx_variant_resolves_correctly(): void
    {
        $this->themeService->activate('default', 'edtechx');

        $this->assertNull($this->themeService->getActiveTheme());
        $this->assertEquals('edtechx', $this->themeService->getActiveVariant());
        $this->assertEquals('frontend.default.home.edtechx', $this->themeService->resolveHomeView());

        $variants = $this->themeService->getVariants('default');
        $variantFiles = array_column($variants, 'file');
        $this->assertContains('index', $variantFiles);
        $this->assertContains('edtechx', $variantFiles);
        $this->assertContains('mentora', $variantFiles);
    }

    public function test_default_theme_mentora_variant_resolves_correctly(): void
    {
        $this->themeService->activate('default', 'mentora');

        $this->assertNull($this->themeService->getActiveTheme());
        $this->assertEquals('mentora', $this->themeService->getActiveVariant());
        $this->assertEquals('frontend.default.home.mentora', $this->themeService->resolveHomeView());
    }

    public function test_default_theme_variants_have_distinct_configurable_defaults(): void
    {
        $homepageSettingService = app(\App\Services\HomepageSettingService::class);

        $mentoraDefaults = $homepageSettingService->getDefaultsFor('default', 'mentora');
        $edtechxDefaults = $homepageSettingService->getDefaultsFor('default', 'edtechx');
        $indexDefaults = $homepageSettingService->getDefaultsFor('default', 'index');

        $this->assertEquals('Best Online Platform to Learn Everything', $mentoraDefaults['hero']['heading']);
        $this->assertEquals('Skill up with courses designed by experts', $edtechxDefaults['hero']['heading']);
        $this->assertEquals('Learn without limits from top instructors', $indexDefaults['hero']['heading']);

        $this->assertEquals('assets/front/img/mentora/hero-student.jpg', $mentoraDefaults['hero']['image_1']);
        $this->assertEquals('assets/front/img/home-1/hero/hero-01.png', $edtechxDefaults['hero']['image_1']);
    }
}
