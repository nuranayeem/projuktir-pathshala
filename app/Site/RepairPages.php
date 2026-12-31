<?php

namespace App\Site;

use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* EduEx 3.0.1 has a few addresses without a page (error 500). They go to the page that has the same list.
   The page of a class has two mistakes: see startLesson and VIDEO_STYLE.
   The feedback of an instructor was lost: see keepFeedback.
   Its files stay as they are. When an update brings the page, take the line out. */
class RepairPages
{
    private const SAME_AS = [
        'admin.courses.pending' => ['admin.courses.index', ['status' => 'pending']],
        'admin.users.index' => ['admin.students.index', []],
    ];

    private const WRONG_WEBSITE = 'href="http://127.0.0.1:8000"';

    /* An uploaded video had its own size, so the right side of it was cut off */
    private const VIDEO_STYLE = '<style>#video-player-container .video-js { width: 100%; height: auto; aspect-ratio: 16 / 9; }</style>';

    public function handle(Request $request, Closure $next): Response
    {
        $name = $request->route()?->getName();
        $page = self::SAME_AS[$name] ?? null;

        if ($name === 'student.courses.lesson.complete') {
            $this->startLesson($request);
        }
        if (str_starts_with((string) $name, 'instructor.assignments.submissions.')) {
            $this->keepFeedback($request);
        }
        if ($name === 'student.courses.access') {
            return $this->addVideoStyle($next($request));
        }

        return $page ? redirect()->route(...$page) : $this->repairWebsiteButton($next($request));
    }

    /* "Mark as Complete" gave error 404 for a class that was open, but whose video was not played yet */
    private function startLesson(Request $request): void
    {
        $lesson = $request->input('lesson_id');
        $course = $request->input('course_id');
        if (! is_numeric($lesson) || ! is_numeric($course)) {
            return;
        }
        $enrollment = Enrollment::where('user_id', $request->user()?->id)
            ->where('course_id', $course)
            ->whereIn('status', ['approved', 'completed'])
            ->first();
        $isInCourse = Lesson::whereKey($lesson)->whereHas('topic', fn ($topic) => $topic->where('course_id', $course))->exists();

        if ($enrollment && $isInCourse) {
            LessonProgress::firstOrCreate([
                'user_id' => $enrollment->user_id, 'lesson_id' => $lesson, 'enrollment_id' => $enrollment->id,
            ]);
        }
    }

    /* The form calls it "feedback", everything else "instructor_notes" */
    private function keepFeedback(Request $request): void
    {
        if ($request->has('feedback') && ! $request->has('instructor_notes')) {
            $request->merge(['instructor_notes' => $request->input('feedback')]);
        }
        $submission = $request->route('submission');
        if ($request->isMethod('GET') && $submission instanceof AssignmentSubmission) {
            $submission->setAttribute('feedback', $submission->instructor_notes); // for the form
        }
    }

    private function addVideoStyle(Response $response): Response
    {
        if (AddMenuItem::isPage($response)) {
            $view = $response->original ?? null;
            $response->setContent(str_replace('</head>', self::VIDEO_STYLE.'</head>', $response->getContent()));
            $response->original = $view; // as in AddMenuItem
        }

        return $this->repairWebsiteButton($response);
    }

    /* "Go to Website" of the students and teachers opens the computer of the developer */
    private function repairWebsiteButton(Response $response): Response
    {
        $isPage = $response instanceof \Illuminate\Http\Response;
        if ($isPage && config('website.url') !== '' && str_contains((string) $response->getContent(), self::WRONG_WEBSITE)) {
            $view = $response->original ?? null;
            $response->setContent(str_replace(self::WRONG_WEBSITE, 'href="'.e(config('website.url')).'"', $response->getContent()));
            $response->original = $view; // as in AddMenuItem
        }

        return $response;
    }
}
