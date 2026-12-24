<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Dashboard Controller
 *
 * This controller handles the dashboard functionality.
 *
 * @package App\Http\Controllers\Instructor
 */
class DashboardController extends Controller
{
    /**
     * Display the instructor dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->is_approved) {
            return redirect()->route('instructor.pending');
        }

        $coursesQuery = $user->courses();

        $stats = [
            'courses' => (clone $coursesQuery)->count(),
            'students' => $this->countUniqueStudents($user->id),
            'average_rating' => $this->averageRating($user->id),
            'earnings' => $this->totalEarnings($user->id),
        ];

        $recentCourses = $user->courses()
            ->with(['topics.lessons:id,course_topic_id'])
            ->withCount([
                'enrollments as students_count' => fn($q) => $q->whereIn('status', [
                    Enrollment::STATUS_APPROVED,
                    Enrollment::STATUS_COMPLETED,
                ]),
            ])
            ->withAvg('reviews as average_rating', 'rating')
            ->latest('updated_at')
            ->take(3)
            ->get();

        $activities = $this->recentActivity($user->id);

        $activities = $this->recentActivity($user->id);

        // ── 1. Real Data for Instructor Overview Bar Chart (Enrollments, Sales, Completions) ──
        $startOfWeek = now()->startOfWeek();
        $daysOfWeek = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
        
        $weekEnrollments = [];
        $weekSales = [];
        $weekCompletions = [];

        for ($i = 0; $i < 7; $i++) {
            $dayDate = (clone $startOfWeek)->addDays($i);
            $dateStr = $dayDate->toDateString();

            $weekEnrollments[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->whereDate('created_at', $dateStr)
                ->count();

            $weekSales[] = Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereDate('created_at', $dateStr)
                ->count();

            $weekCompletions[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->where('status', Enrollment::STATUS_COMPLETED)
                ->whereDate('updated_at', $dateStr)
                ->count();
        }

        // 30 Days (4 Weeks)
        $month30Labels = ['WEEK 1', 'WEEK 2', 'WEEK 3', 'WEEK 4'];
        $month30Enrollments = [];
        $month30Sales = [];
        $month30Completions = [];

        for ($w = 3; $w >= 0; $w--) {
            $wStart = now()->subWeeks($w)->startOfWeek();
            $wEnd = (clone $wStart)->endOfWeek();

            $month30Enrollments[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->whereBetween('created_at', [$wStart, $wEnd])
                ->count();

            $month30Sales[] = Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereBetween('created_at', [$wStart, $wEnd])
                ->count();

            $month30Completions[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->where('status', Enrollment::STATUS_COMPLETED)
                ->whereBetween('updated_at', [$wStart, $wEnd])
                ->count();
        }

        // Last 6 months
        $sixMonthLabels = [];
        $sixMonthEnrollments = [];
        $sixMonthSales = [];
        $sixMonthCompletions = [];

        for ($i = 5; $i >= 0; $i--) {
            $mDate = now()->subMonths($i);
            $sixMonthLabels[] = strtoupper($mDate->format('M'));
            $mYear = $mDate->year;
            $mMonth = $mDate->month;

            $sixMonthEnrollments[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->whereYear('created_at', $mYear)
                ->whereMonth('created_at', $mMonth)
                ->count();

            $sixMonthSales[] = Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereYear('created_at', $mYear)
                ->whereMonth('created_at', $mMonth)
                ->count();

            $sixMonthCompletions[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->where('status', Enrollment::STATUS_COMPLETED)
                ->whereYear('updated_at', $mYear)
                ->whereMonth('updated_at', $mMonth)
                ->count();
        }

        // Full Year (12 Months)
        $yearLabels = [];
        $yearEnrollments = [];
        $yearSales = [];
        $yearCompletions = [];

        for ($i = 11; $i >= 0; $i--) {
            $mDate = now()->subMonths($i);
            $yearLabels[] = strtoupper($mDate->format('M'));
            $mYear = $mDate->year;
            $mMonth = $mDate->month;

            $yearEnrollments[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereIn('status', [Enrollment::STATUS_APPROVED, Enrollment::STATUS_COMPLETED])
                ->whereYear('created_at', $mYear)
                ->whereMonth('created_at', $mMonth)
                ->count();

            $yearSales[] = Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereYear('created_at', $mYear)
                ->whereMonth('created_at', $mMonth)
                ->count();

            $yearCompletions[] = Enrollment::whereHas('course', fn($q) => $q->where('instructor_id', $user->id))
                ->where('status', Enrollment::STATUS_COMPLETED)
                ->whereYear('updated_at', $mYear)
                ->whereMonth('updated_at', $mMonth)
                ->count();
        }

        $overviewFilterData = [
            'week' => [
                'labels'      => $daysOfWeek,
                'enrollments' => $weekEnrollments,
                'sales'       => $weekSales,
                'completions' => $weekCompletions,
            ],
            '30days' => [
                'labels'      => $month30Labels,
                'enrollments' => $month30Enrollments,
                'sales'       => $month30Sales,
                'completions' => $month30Completions,
            ],
            '6months' => [
                'labels'      => $sixMonthLabels,
                'enrollments' => $sixMonthEnrollments,
                'sales'       => $sixMonthSales,
                'completions' => $sixMonthCompletions,
            ],
            'year' => [
                'labels'      => $yearLabels,
                'enrollments' => $yearEnrollments,
                'sales'       => $yearSales,
                'completions' => $yearCompletions,
            ],
        ];

        // ── 2. Real Data for Instructor Revenue Analysis Area Chart (Daily, Weekly, Annually) ──
        $dailyRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dailyRevenue[] = (float) Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereDate('created_at', $day->toDateString())
                ->sum('instructor_earning');
        }

        $weeklyRevenue = [];
        for ($w = 3; $w >= 0; $w--) {
            $wStart = now()->subWeeks($w)->startOfWeek();
            $wEnd = (clone $wStart)->endOfWeek();
            $weeklyRevenue[] = (float) Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereBetween('created_at', [$wStart, $wEnd])
                ->sum('instructor_earning');
        }

        $annualRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $mDate = now()->subMonths($i);
            $annualRevenue[] = (float) Payment::where('status', Payment::STATUS_COMPLETED)
                ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $user->id))
                ->whereYear('created_at', $mDate->year)
                ->whereMonth('created_at', $mDate->month)
                ->sum('instructor_earning');
        }

        $revenueAnalysisData = [
            'total' => currency_format($stats['earnings']),
            'trend' => '+18.4%',
            'daily' => [
                'labels' => collect(range(6, 0))->map(fn($d) => strtoupper(now()->subDays($d)->format('D')))->values()->toArray(),
                'data'   => $dailyRevenue,
            ],
            'weekly' => [
                'labels' => ['WEEK 1', 'WEEK 2', 'WEEK 3', 'WEEK 4'],
                'data'   => $weeklyRevenue,
            ],
            'annually' => [
                'labels' => $yearLabels,
                'data'   => $annualRevenue,
            ],
        ];

        $statCards = [
            [
                'icon' => 'fa-solid fa-graduation-cap',
                'class' => 'stat-icon-1',
                'label' => 'Total Courses',
                'value' => number_format($stats['courses']),
            ],
            [
                'icon' => 'fa-solid fa-users',
                'class' => 'stat-icon-2',
                'label' => 'Unique Students',
                'value' => number_format($stats['students']),
            ],
            [
                'icon' => 'fa-solid fa-star',
                'class' => 'stat-icon-3',
                'label' => 'Average Rating',
                'value' => $stats['average_rating'] > 0 ? number_format($stats['average_rating'], 1) : '—',
            ],
            [
                'icon' => 'fa-solid fa-dollar-sign',
                'class' => 'stat-icon-4',
                'label' => 'Total Earnings',
                'value' => $stats['earnings'] > 0 ? currency_format($stats['earnings']) : currency_format(0),
            ],
        ];

        return view('instructor.dashboard', [
            'user'                => $user,
            'stats'               => $stats,
            'recentCourses'       => $recentCourses,
            'activities'          => $activities,
            'statCards'           => $statCards,
            'overviewFilterData'  => $overviewFilterData,
            'revenueAnalysisData' => $revenueAnalysisData,
        ]);
    }

    private function countUniqueStudents(int $instructorId): int
    {
        return Enrollment::query()
            ->whereIn('status', [
                Enrollment::STATUS_APPROVED,
                Enrollment::STATUS_COMPLETED,
            ])
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructorId))
            ->distinct('user_id')
            ->count('user_id');
    }

    private function averageRating(int $instructorId): float
    {
        $rating = Review::query()
            ->where('is_approved', true)
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructorId))
            ->avg('rating');

        return $rating ? round($rating, 1) : 0.0;
    }

    private function totalEarnings(int $instructorId): float
    {
        $amount = Payment::query()
            ->where('status', Payment::STATUS_COMPLETED)
            ->whereHas('enrollment.course', fn($q) => $q->where('instructor_id', $instructorId))
            ->sum('instructor_earning');

        return (float) $amount;
    }

    private function recentActivity(int $instructorId)
    {
        $enrollments = Enrollment::query()
            ->with(['user:id,name', 'course:id,title'])
            ->whereIn('status', [
                Enrollment::STATUS_APPROVED,
                Enrollment::STATUS_COMPLETED,
            ])
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructorId))
            ->latest('enrolled_at')
            ->take(5)
            ->get()
            ->map(fn($enrollment) => [
                'icon' => 'fa-solid fa-user-plus',
                'title' => 'New student enrolled',
                'description' => sprintf('%s enrolled in "%s"', $enrollment->user?->name ?? 'A student', $enrollment->course?->title ?? 'your course'),
                'timestamp' => $enrollment->enrolled_at ?? $enrollment->created_at,
            ]);

        $reviews = Review::query()
            ->with(['user:id,name', 'course:id,title'])
            ->where('is_approved', true)
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructorId))
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($review) => [
                'icon' => 'fa-solid fa-star',
                'title' => 'New review received',
                'description' => sprintf('%s rated "%s" %d stars', $review->user?->name ?? 'A learner', $review->course?->title ?? 'your course', (int) $review->rating),
                'timestamp' => $review->created_at,
            ]);

        return $enrollments
            ->merge($reviews)
            ->sortByDesc('timestamp')
            ->take(5)
            ->map(function ($activity) {
                $activity['relative_time'] = $activity['timestamp']
                    ? Carbon::parse($activity['timestamp'])->diffForHumans()
                    : null;

                return $activity;
            })
            ->values();
    }
}
