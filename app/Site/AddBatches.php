<?php

namespace App\Site;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* Shows the roll numbers and batches on the pages of the dashboard: the student sees the own ones, the teacher finds
   "Batches" in the menu, and the admin sees the roll under the name. Added to the finished page, as in AddMenuItem.php */
class AddBatches
{
    private const TEACHER_MENU = '~<li class="eduex-menu-item">\s*<a href="[^"]*/instructor/students".*?</li>~s';

    /* The place on a page of the student */
    private const STUDENT_PAGES = [
        'student.dashboard' => '~<div class="eduex-greeting-header">.*?</div>~s',
        'student.my-courses' => '~(?=<div class="eduex-filter-bar mb-4">)~',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! AddMenuItem::isPage($response) || ! $request->user()) {
            return $response;
        }

        return match ($request->user()->role) {
            'instructor' => $this->add($response, self::TEACHER_MENU, fn () => view('site.teacher-batches-menu')->render(), 'eduex-sidebar-menu-wrap'),
            'student' => $this->forStudent($request, $response),
            'admin' => $this->forAdmin($request, $response),
            default => $response,
        };
    }

    private function forStudent(Request $request, Response $response): Response
    {
        $place = self::STUDENT_PAGES[$request->route()?->getName()] ?? null;
        if (! $place) {
            return $response;
        }
        $user = $request->user()->id;
        if (! Roll::of($user)) {
            Roll::giveMissing($user);
        }
        $details = ['roll' => Roll::of($user), 'batches' => Batch::ofStudent($user)];

        return $this->add($response, $place, fn () => view('site.student-batches', $details)->render(), 'eduex-greeting-title');
    }

    private function forAdmin(Request $request, Response $response): Response
    {
        $view = $response->original ?? null;
        $data = $view instanceof \Illuminate\View\View ? $view->getData() : [];
        $students = match ($request->route()?->getName()) {
            'admin.students.index' => collect($data['students']?->items() ?? []),
            'admin.enrollments.index' => collect($data['enrollments']?->items() ?? [])->pluck('user')->filter(),
            'admin.students.show' => collect([$data['student'] ?? null])->filter(),
            default => collect(),
        };
        if ($students->isEmpty()) {
            return $response;
        }

        $rolls = Roll::ofMany($students->pluck('id'));
        $changes = [];
        foreach ($students->unique('id')->filter(fn (User $student) => $rolls->has($student->id)) as $student) {
            $email = e($student->email);
            $changes["<small class=\"text-muted\">$email</small>"] = "<small class=\"text-muted\">$email</small><br><small><b>{$rolls[$student->id]}</b></small>";
            $changes["<strong>Email:</strong> $email</p>"] = "<strong>Email:</strong> $email</p><p class=\"mb-2\"><strong>Roll:</strong> {$rolls[$student->id]}</p>";
        }
        $response->setContent(strtr($response->getContent(), $changes));
        $response->original = $view;

        return $response;
    }

    /* $sign  stands on every page that should have the place */
    private function add(Response $response, string $place, Closure $text, string $sign): Response
    {
        $old = $response->getContent();
        if (! str_contains($old, $sign)) {
            return $response;
        }
        $text = $text();
        $html = preg_replace_callback($place, fn ($found) => $found[0].$text, $old, 1, $count);
        if ($count !== 1) {
            Log::warning('The batches have no place on the page any more: app/Site/AddBatches.php');

            return $response;
        }
        $view = $response->original ?? null;
        $response->setContent($html);
        $response->original = $view;

        return $response;
    }
}
