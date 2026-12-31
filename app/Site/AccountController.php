<?php

namespace App\Site;

use App\Models\User;
use App\Models\UserNotificationSetting;
use App\Services\NotificationPreferenceService;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/* Students and teachers have their account on the website and their dashboard here. The website signs them in:

   1. Its API asks with the secret key and the id of the account (open). A new account gets its user here.
      A new teacher waits in "Pending Instructors", as after a normal application, and finds the dashboard locked
      until then: LockedTeacher.php, TeacherFormController.php
   2. It gets an address that works once, for one minute. The browser goes there (enter) and is signed in.

   Who the admin added here has no account on the website: the sign-in page of the website asks signIn for them.
   A student gets one there at the first sign-in, because only the website sells the courses.

   Never the staff: an admin only signs in with the own password, at /ppi-admin. */
class AccountController
{
    private const DASHBOARDS = ['student' => 'student.dashboard', 'instructor' => 'instructor.dashboard'];

    private const NO_PHOTO = 'assets/front/img/home-1/courses/client-01.png'; // student/partials/header.blade.php

    /* …/site-door/{token}?page=settings: the menu of the website goes to these pages (server/src/utils/dashboard.js) */
    private const PAGES = [
        'student' => ['my-courses' => 'student.my-courses', 'certificates' => 'student.certificates', 'settings' => 'student.settings'],
        'instructor' => ['my-courses' => 'instructor.courses', 'settings' => 'instructor.settings'],
    ];

    /* POST /api/site/accounts/{account} */
    public function open(Request $request, string $account): JsonResponse
    {
        $form = $request->validate([
            'isNew' => 'required|boolean',
            'role' => 'required|in:student,teacher',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20', // a student the admin added can have none
            'subject' => 'required_if:role,teacher|string|max:255',
            'experience' => 'required_if:role,teacher|string|max:255',
            'isVerified' => 'boolean', // a teacher has opened the link in our email
            'courses' => 'array|max:500',
            'courses.*' => 'integer',
            'orders' => 'array|max:500', // the same orders, with what was paid
            ...OrderPayments::rules('orders.*'),
        ]);

        $user = $this->findUser($account);
        if (! $user && ! $form['isNew']) {
            return response()->json(['message' => 'The account was deleted'], 404);
        }
        if (! $user) {
            // Never the account of somebody else: the website does not check who owns an email address
            if (User::where('email', $form['email'])->exists()) {
                return response()->json(['message' => 'The email is used'], 409);
            }
            $user = $this->create($account, $form);
        }

        $isVerified = $form['isVerified'] ?? true;
        $this->checkEmail($user, $form['email'], $isVerified);

        $isTeacher = $user->role === 'instructor';
        if (! $isTeacher) {
            OrderedCourses::add($user, $form['courses'] ?? []); // the orders with a confirmed payment
            foreach ($form['orders'] ?? [] as $order) {
                OrderPayments::add($user, $order);
            }
        }
        $status = match (true) {
            ! $isTeacher, (bool) $user->is_approved => 'active',
            $user->rejection_reason !== null => 'rejected',
            default => 'pending',
        };

        return response()->json([
            'status' => $status,
            'reason' => $status === 'rejected' ? (string) $user->rejection_reason : '',
            'address' => $status === 'active' || $isVerified ? $this->makeAddress($user) : null,
        ]);
    }

    /* POST /api/site/accounts/{account}/photo: the picture for the header of the website, the same one as in the header
       here. Who has none gets the picture that EduEx shows then. null without an account.
       Not asset(): the website asks at the address of this server, which no visitor can open (OneDomain.php) */
    public function photo(string $account): JsonResponse
    {
        $user = $this->findUser($account);

        return response()->json([
            'photo' => $user ? rtrim(config('app.url'), '/').'/'.($user->profile_photo ? 'storage/'.$user->profile_photo : self::NO_PHOTO) : null,
        ]);
    }

    /* POST /api/site/sign-in: the email and password of somebody the admin added here.
       account  the id of the new account on the website, which belongs to this student from now on
       An admin gets the same answer as a wrong password */
    public function signIn(Request $request, OtpService $code): JsonResponse
    {
        $form = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
            'account' => ['nullable', 'regex:/^[a-f0-9]{24}$/D'],
        ]);

        $user = Auth::validate(Arr::only($form, ['email', 'password'])) ? User::where('email', $form['email'])->first() : null;
        if (! $user || ! isset(self::DASHBOARDS[$user->role])) {
            return response()->json(['status' => 'wrong']);
        }
        // These need one more step, which only the sign-in page here has
        $needsVerifying = settings('authentication.security.email_verification_required', false) && ! $user->hasVerifiedEmail();
        if ($code->enabled() || $needsVerifying) {
            return response()->json(['status' => 'more', 'address' => rtrim(config('app.url'), '/').'/ppi-admin']);
        }

        if (isset($form['account'])) {
            return response()->json(['status' => StudentSession::link($user, $form['account']) ? 'active' : 'wrong']);
        }

        return response()->json([
            'status' => 'active',
            'address' => $this->makeAddress($user),
            'user' => [
                'role' => $user->role === 'instructor' ? 'teacher' : 'student',
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'subject' => $user->specialization,
            ],
        ]);
    }

    /* GET /site-door/{token} */
    public function enter(Request $request, string $token): RedirectResponse
    {
        $user = User::find(Cache::pull(self::key($token)));
        $dashboard = self::DASHBOARDS[$user?->role] ?? null;

        // Used already or too late. The sign-in page of the website has a button for a new one
        if (! $dashboard) {
            return redirect()->away(config('website.url').'/sign-in');
        }

        Auth::logout();
        $request->session()->invalidate(); // nothing of who was signed in here before
        Auth::login($user);
        $request->session()->regenerate();

        $page = $request->query('page');
        $route = is_string($page) ? (self::PAGES[$user->role][$page] ?? $dashboard) : $dashboard;

        return redirect()->route($route)->withHeaders(['Cache-Control' => 'no-store', 'Referrer-Policy' => 'no-referrer']);
    }

    /* Until the link in our email is opened the address can still change: somebody typed it wrong */
    private function checkEmail(User $user, string $email, bool $isVerified): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }
        if ($user->email !== $email && DB::table('site_accounts')->where('user_id', $user->id)->exists()) {
            abort_if(User::where('email', $email)->whereKeyNot($user->id)->exists(), 409, 'The email is used');
            $user->updateQuietly(['email' => $email]); // the website knows it
        }
        if ($isVerified) {
            $user->markEmailAsVerified();
        }
    }

    private function create(string $account, array $form): User
    {
        $isTeacher = $form['role'] === 'teacher';

        return DB::transaction(function () use ($account, $form, $isTeacher) {
            $user = User::create([
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'] ?? null,
                'password' => Str::random(40), // they sign in on the website, not here
                'role' => $isTeacher ? 'instructor' : 'student',
                'is_approved' => ! $isTeacher,
                'specialization' => $form['subject'] ?? null,
                'years_experience' => $form['experience'] ?? null,
            ]);
            if ($form['isVerified'] ?? true) {
                $user->markEmailAsVerified(); // as after signing up here
            }
            UserNotificationSetting::updateOrCreate(
                ['user_id' => $user->id],
                ['preferences' => app(NotificationPreferenceService::class)->defaultsForUser($user)]
            );
            DB::table('site_accounts')->insert([
                'website_id' => $account, 'user_id' => $user->id, 'created_at' => now(), 'updated_at' => now(),
            ]);

            return $user;
        });
    }

    private function makeAddress(User $user): string
    {
        $token = Str::random(64);
        Cache::put(self::key($token), $user->id, 60);

        return rtrim(config('app.url'), '/').route('site.door', $token, false);
    }

    private static function key(string $token): string
    {
        return 'site.door.'.hash('sha256', $token);
    }

    private function findUser(string $account): ?User
    {
        $id = DB::table('site_accounts')->where('website_id', $account)->value('user_id');

        return $id ? User::whereIn('role', array_keys(self::DASHBOARDS))->find($id) : null;
    }
}
