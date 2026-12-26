<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

/**
 * About Controller
 *
 * This controller handles the about page functionality.
 *
 * @package App\Http\Controllers\Front
 */
class AboutController extends Controller
{
    /**
     * Display the about page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function __invoke(): View
    {
        $meta = frontend_meta('about', null, []);

        $totalCourses = Course::count();
        $approvedInstructors = User::where('role', 'instructor')->where('is_approved', true)->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalEnrollments = Enrollment::whereIn('status', [
            Enrollment::STATUS_APPROVED,
            Enrollment::STATUS_COMPLETED,
        ])->count();
        $totalReviews = Review::where('is_approved', true)->count();

        $topCategories = CourseCategory::query()
            ->where('is_active', true)
            ->withCount('courses')
            ->orderByDesc('courses_count')
            ->take(6)
            ->get()
            ->transform(function (CourseCategory $category) {
                $category->setAttribute('description_excerpt', Str::limit((string) $category->description, 90));

                return $category;
            });

        $featuredInstructors = User::query()
            ->where('role', 'instructor')
            ->where('is_approved', true)
            ->withCount('courses')
            ->with(['courses' => function ($query) {
                $query->withCount(['enrollments as students_count' => function ($enrollmentQuery) {
                    $enrollmentQuery->whereIn('status', [
                        Enrollment::STATUS_APPROVED,
                        Enrollment::STATUS_COMPLETED,
                    ]);
                }]);
            }])
            ->orderByDesc('courses_count')
            ->take(4)
            ->get()
            ->transform(function (User $instructor) {
                $instructor->setAttribute('students_count', $instructor->courses->sum('students_count'));

                return $instructor;
            });

        $recentReviews = Review::query()
            ->with(['user:id,name,profile_photo', 'course:id,title'])
            ->where('is_approved', true)
            ->latest()
            ->take(3)
            ->get()
            ->transform(function (Review $review) {
                $review->setAttribute('comment_excerpt', Str::limit((string) $review->comment, 180));

                return $review;
            });

        $heroSettings = frontend_setting('pages.about.hero', []);
        $hero = [
            'subheading' => $heroSettings['subheading'] ?? __('frontend.about_us'),
            'heading' => $heroSettings['heading'] ?? __('frontend.about_impact'),
            'description' => $heroSettings['description'] ?? site_name() . ' ' . __('frontend.about_fallback_desc'),
            'cta_label' => $heroSettings['cta_label'] ?? __('frontend.explore_courses'),
            'cta_url' => $heroSettings['cta_url'] ?? route('courses'),
            'author_name' => $heroSettings['author_name'] ?? site_name() . ' ' . __('frontend.menu'),
            'author_title' => $heroSettings['author_title'] ?? __('frontend.lifelong_learning'),
            'image_1' => frontend_media($heroSettings['image_1'] ?? null, 'assets/front/img/home-1/about/about-01.png'),
            'image_2' => frontend_media($heroSettings['image_2'] ?? null, 'assets/front/img/home-1/about/about-02.png'),
            'image_3' => frontend_media($heroSettings['image_3'] ?? null, 'assets/front/img/home-1/about/about-03.png'),
            'author_image' => frontend_media($heroSettings['author_image'] ?? null, 'assets/front/img/home-1/about/client-01.png'),
        ];

        $categorySettings = frontend_setting('pages.about.category', frontend_setting('pages.home.category', []));
        $category = [
            'bg_image' => frontend_media($categorySettings['bg_image'] ?? null, 'assets/front/img/home-1/category/category-bg.jpg'),
        ];

        $featureSettings = frontend_setting('pages.about.features', []);
        $highlightSettings = frontend_setting('pages.about.highlights', []);

        $ctaSettings = frontend_setting('pages.about.cta', []);
        $cta = [
            'heading' => $ctaSettings['heading'] ?? __('frontend.ready_take_step'),
            'description' => $ctaSettings['description'] ?? site_name() . ' ' . __('frontend.upskilling_desc'),
            'primary_label' => $ctaSettings['primary_label'] ?? __('frontend.browse_courses'),
            'primary_url' => $ctaSettings['primary_url'] ?? route('courses'),
            'secondary_label' => $ctaSettings['secondary_label'] ?? null,
            'secondary_url' => $ctaSettings['secondary_url'] ?? route('instructors.index'),
            'bg_image' => frontend_media($ctaSettings['bg_image'] ?? null, 'assets/front/img/home-1/cta/cta-bg.jpg'),
            'shape_1' => frontend_media($ctaSettings['shape_1'] ?? null, 'assets/front/img/home-1/cta/shape-01.png'),
            'shape_2' => frontend_media($ctaSettings['shape_2'] ?? null, 'assets/front/img/home-1/cta/shape-02.png'),
            'shape_3' => frontend_media($ctaSettings['shape_3'] ?? null, 'assets/front/img/home-1/cta/shape-03.png'),
        ];

        return theme_view('about.index', [
            'pageTitle' => $meta['title'] ?? 'About ' . site_name(),
            'metaDescription' => $meta['description'] ?? null,
            'stats' => [
                'courses' => $totalCourses,
                'instructors' => $approvedInstructors,
                'students' => $totalStudents,
                'enrollments' => $totalEnrollments,
                'reviews' => $totalReviews,
            ],
            'topCategories' => $topCategories,
            'featuredInstructors' => $featuredInstructors,
            'recentReviews' => $recentReviews,
            'hero' => $hero,
            'heroSettings' => $heroSettings,
            'category' => $category,
            'categorySettings' => $categorySettings,
            'featureSettings' => $featureSettings,
            'highlightSettings' => $highlightSettings,
            'cta' => $cta,
            'ctaSettings' => $ctaSettings,
        ]);
    }
}
