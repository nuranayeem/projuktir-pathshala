<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * My Courses Controller
 *
 * Handles the student's enrolled courses listing, filtering, and progress tracking.
 *
 * @package App\Http\Controllers\Student
 */
class MyCoursesController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->currentUser();
        $statusFilter = $request->query('filter', 'all');
        $searchQuery = trim($request->query('search', ''));

        $baseQuery = Enrollment::with(['course.instructor', 'course.topics.lessons', 'course.category', 'payment'])
            ->where('user_id', $user->id)
            ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED]);

        if (!empty($searchQuery)) {
            $baseQuery->whereHas('course', function ($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%");
            });
        }

        // Count totals for filter tabs
        $totalCount = (clone $baseQuery)->count();
        $inProgressCount = (clone $baseQuery)->where('status', Enrollment::STATUS_APPROVED)->count();
        $completedCount = (clone $baseQuery)->where('status', Enrollment::STATUS_COMPLETED)->count();

        if ($statusFilter === 'in_progress') {
            $baseQuery->where('status', Enrollment::STATUS_APPROVED);
        } elseif ($statusFilter === 'completed') {
            $baseQuery->where('status', Enrollment::STATUS_COMPLETED);
        }

        $enrollments = $baseQuery->orderByDesc('enrolled_at')->paginate(9)->withQueryString();

        $transformed = $enrollments->getCollection()->values()->map(function (Enrollment $enrollment, int $index) {
            $course = $enrollment->course;
            $totalCourseLessons = $course?->topics->sum(fn ($topic) => $topic->lessons->count()) ?? 0;
            $completedCourseLessons = LessonProgress::where('enrollment_id', $enrollment->id)
                ->where('is_completed', true)
                ->count();

            $isCompleted = $enrollment->status === Enrollment::STATUS_COMPLETED;
            $progressPercentage = $totalCourseLessons > 0 
                ? min(100, round(($completedCourseLessons / $totalCourseLessons) * 100)) 
                : ($isCompleted ? 100 : 0);

            $categoryName = is_object($course?->category) 
                ? $course->category->name 
                : (is_string($course?->category) ? ucfirst($course->category) : 'Course');

            $courseFeaturedImage = course_image($course?->featured_image);

            return [
                'id' => $enrollment->id,
                'course_id' => $course?->id,
                'course_title' => $course?->title ?? 'Untitled Course',
                'course_slug' => $course?->slug ?? $course?->id,
                'course_category' => $categoryName,
                'is_live_course' => $course?->is_live_course ?? false,
                'featured_image' => $course?->featured_image,
                'featured_image_url' => $courseFeaturedImage,
                'intro_video' => $course?->intro_video,
                'status' => $enrollment->status,
                'price_label' => $this->priceLabel($course),
                'lesson_count' => $totalCourseLessons,
                'completed_lessons' => $completedCourseLessons,
                'progress_percentage' => $progressPercentage,
                'max_students' => $course?->max_students,
                'instructor_name' => $course?->instructor->name ?? 'Instructor',
                'instructor_avatar' => $course?->instructor->profile_photo,
                'enrolled_at' => $enrollment->enrolled_at,
                'animation_delay' => ($index % 6) * 0.1,
                'is_pending' => $enrollment->status === Enrollment::STATUS_PENDING,
                'is_approved' => $enrollment->status === Enrollment::STATUS_APPROVED,
                'is_completed' => $isCompleted,
            ];
        });

        $enrollments->setCollection($transformed);

        return view('student.my-courses', [
            'enrollments' => $enrollments,
            'user' => $user,
            'statusFilter' => $statusFilter,
            'searchQuery' => $searchQuery,
            'totalCount' => $totalCount,
            'inProgressCount' => $inProgressCount,
            'completedCount' => $completedCount,
        ]);
    }

    private function priceLabel($course): string
    {
        if (! $course) {
            return 'Free';
        }

        if ($course->pricing_model === 'free') {
            return 'Free';
        }

        if ($course->sale_price) {
            return '$' . number_format($course->sale_price, 2);
        }

        return '$' . number_format($course->regular_price ?? 0, 2);
    }

    private function currentUser(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }
}
