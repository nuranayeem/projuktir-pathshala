<?php

namespace App\Site;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* Shows the application of a new teacher to the admin: the state in "Pending Instructors", the form on the page of the
   teacher, and its settings in the menu. Added to the finished page, as in AddMenuItem.php */
class AddTeacherForm
{
    private const MENU = '~<li\s+class="[^"]*">\s*<a class="nav-link" href="[^"]*/admin/instructors/pending">.*?</li>~s';

    private const CARD = '~(?=<!-- Action Buttons -->)~';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $user = $request->user();
        if (! $request->is('admin', 'admin/*') || ! AddMenuItem::isPage($response) || $user?->role !== 'admin'
            || ! ($user->hasRole('super-admin') || $user->can('instructors.approve'))) {
            return $response;
        }

        $view = $response->original ?? null;
        $data = $view instanceof \Illuminate\View\View ? $view->getData() : [];
        $html = $this->add($response->getContent(), self::MENU, view('site.teacher-form-menu')->render(), 'admin/instructors/pending"');
        $page = $request->route()?->getName();
        if ($page === 'admin.instructors.show' && isset($data['instructor'])) {
            $html = $this->add($html, self::CARD, $this->makeCard($data['instructor']), 'Instructor Header');
        }
        if ($page === 'admin.instructors.pending' && isset($data['pendingInstructors'])) {
            $html = $this->addStates($html, $data['pendingInstructors']->items());
        }
        $response->setContent($html);
        $response->original = $view; // the tests and other code read the view from here

        return $response;
    }

    private function makeCard(User $teacher): string
    {
        $form = TeacherForm::where('user_id', $teacher->id)->first();

        // Who was approved before there was a form has nothing to show
        return $teacher->is_approved && ! $form
            ? ''
            : view('site.teacher-form-card', ['teacher' => $teacher, 'form' => $form, 'state' => TeacherForm::stateOf($teacher, $form)])->render();
    }

    /** @param User[] $teachers */
    private function addStates(string $html, array $teachers): string
    {
        $forms = TeacherForm::whereIn('user_id', array_column($teachers, 'id'))->get()->keyBy('user_id');
        $changes = [];
        foreach ($teachers as $teacher) {
            [$text, $color] = TeacherForm::stateOf($teacher, $forms[$teacher->id] ?? null);
            $email = '<small class="text-muted">'.e($teacher->email).'</small>';
            $changes[$email] = "$email<br><span class=\"badge badge-$color\">$text</span>";
        }

        return $changes ? strtr($html, $changes) : $html;
    }

    /* $sign  stands on every page that should have the place */
    private function add(string $html, string $place, string $text, string $sign): string
    {
        $new = preg_replace_callback($place, fn ($found) => $found[0].$text, $html, 1, $count);
        if ($count !== 1 && str_contains($html, $sign)) {
            Log::warning('The application of a teacher has no place on the page any more: app/Site/AddTeacherForm.php');
        }

        return $new ?? $html;
    }
}
