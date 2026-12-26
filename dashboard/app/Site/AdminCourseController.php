<?php

namespace App\Site;

use App\Http\Controllers\Instructor\CourseBuilderController;
use App\Models\Course;
use App\Models\User;
use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/* "New course" and "Edit" for the website. It is the course form of the instructors, as the dashboard
   draws it. The admin chooses the mentor, the dashboard saves the course as that mentor, and it is
   published without a review. */
class AdminCourseController
{
    public function create(): Page
    {
        return $this->form(Auth::user(), 'create', []);
    }

    public function edit(int $id): Page
    {
        return $this->form(Course::findOrFail($id)->instructor, 'edit', ['id' => $id]);
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null, fn () => $this->call('store'));
    }

    public function update(Request $request, int $id): Response
    {
        $course = Course::findOrFail($id);

        return $this->save($request, $course->status, function (User $mentor) use ($course) {
            $course->update(['instructor_id' => $mentor->id]);

            return $this->call('update', ['id' => $course->id]);
        });
    }

    /* The page of the instructors, with our addresses and the choice of the mentor in it */
    private function form(User $user, string $method, array $values): Page
    {
        // The form is also there for a course of a mentor who is not approved any more
        $mentor = clone $user;
        $mentor->is_approved = true;

        $html = $this->actAs($mentor, fn () => $this->asRoute(
            "instructor.courses.$method",
            fn () => $this->call($method, $values)->render()
        ));
        $id = $values['id'] ?? null;
        $save = $id ? route('admin.website.courses.update', $id) : route('admin.website.courses.store');
        $theirs = $id ? route('instructor.courses.update', $id) : route('instructor.courses.store');

        $html = $this->change($html, 'action="'.$theirs.'"', 'action="'.$save.'"');
        $html = $this->change(
            $html,
            '<div class="builder-step active" data-step="1">',
            view('site.course-mentor', ['mentors' => $this->mentors(), 'chosen' => $id ? $user->id : null])->render()
                .'<div class="builder-step active" data-step="1">'
        );
        $html = str_replace(
            ['href="'.route('instructor.courses').'"', 'Submit for Review', 'Submit Course for Review'],
            ['href="'.route('admin.website.details.index', 'course').'"', 'Publish', 'Publish Course'],
            $html
        );

        return response($html);
    }

    /* The form must not send a course to the wrong place, so a changed page is an error */
    private function change(string $html, string $from, string $to): string
    {
        abort_if(substr_count($html, $from) !== 1, 500, 'The course form of the dashboard has changed: app/Site/AdminCourseController.php');

        return str_replace($from, $to, $html);
    }

    /* The mentors that can have a course */
    private function mentors()
    {
        return User::where('role', 'instructor')->where('is_approved', true)->orderBy('name')->get(['id', 'name']);
    }

    private function save(Request $request, ?string $before, Closure $save): Response
    {
        $request->validate(
            ['mentor_id' => ['required', Rule::in($this->mentors()->modelKeys())]],
            ['mentor_id.*' => AdminLanguage::pick('একজন মেন্টর বেছে নিন।', 'Please choose a mentor.')],
        );
        $mentor = User::findOrFail($request->input('mentor_id'));
        $canPublish = $request->user()->can('courses.approve') || $request->user()->hasRole('super-admin');

        DB::beginTransaction();
        try {
            $response = $this->actAs($mentor, fn () => $save($mentor));
            if ($response instanceof JsonResponse && $response->isSuccessful()) {
                $this->finish($response, $before, $canPublish);
                DB::commit();
            } else {
                DB::rollBack();
            }
        } catch (Throwable $error) {
            DB::rollBack();
            throw $error;
        }

        return $response;
    }

    /* Publishes the course, and goes on to its fields for the website.
       "Save draft" does not take a published course off the website: the status is changed in "Courses" */
    private function finish(JsonResponse $response, ?string $before, bool $canPublish): void
    {
        $answer = $response->getData(true);
        $course = Course::findOrFail($answer['course']['id']);

        if ($canPublish && ($course->status === 'pending' || $before === 'published')) {
            $course->status = 'published';
            $course->rejection_reason = null;
        }
        $course->deleted_date = null;
        $course->save();

        $message = $course->status === 'published'
            ? AdminLanguage::pick('কোর্সটি প্রকাশিত হয়েছে। এবার ওয়েবসাইটের তথ্য দিন।', 'The course is published. Now fill in the details for the website.')
            : AdminLanguage::pick('কোর্সটি সেভ হয়েছে, এখনো প্রকাশিত হয়নি।', 'The course is saved, but not published yet.');
        ToastMagic::success($message);

        $answer['message'] = $message;
        $answer['course']['status'] = $course->status;
        $answer['course']['url'] = route('admin.website.details.edit', ['course', $course->id]);
        $response->setData($answer);
    }

    private function call(string $method, array $values = [])
    {
        return app()->call([app(CourseBuilderController::class), $method], $values);
    }

    /* Only for this call, the sign in of the admin does not change */
    private function actAs(User $user, Closure $work)
    {
        $admin = Auth::user();
        Auth::setUser($user);

        try {
            return $work();
        } finally {
            Auth::setUser($admin);
        }
    }

    /* The page looks at the name of its route to choose the layout of the course form */
    private function asRoute(string $name, Closure $work)
    {
        $request = request();
        $resolver = $request->getRouteResolver();
        $request->setRouteResolver(fn () => Route::getRoutes()->getByName($name));

        try {
            return $work();
        } finally {
            $request->setRouteResolver($resolver);
        }
    }
}
