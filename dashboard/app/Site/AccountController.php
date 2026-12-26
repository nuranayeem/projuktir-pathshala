<?php

namespace App\Site;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\UserNotificationSetting;
use App\Services\NotificationPreferenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/* Students and teachers have their account on the website and their dashboard here. The website signs them in:

   1. Its API asks with the secret key and the id of the account (open). A new account gets its user here.
      A new teacher waits in "Pending Instructors", as after a normal application.
   2. It gets an address that works once, for one minute. The browser goes there (enter) and is signed in.

   Never the staff: an admin only signs in with the own password, at /ppi-admin. */
class AccountController
{
    private const DASHBOARDS = ['student' => 'student.dashboard', 'instructor' => 'instructor.dashboard'];

    /* POST /api/site/accounts/{account} */
    public function open(Request $request, string $account): JsonResponse
    {
        $form = $request->validate([
            'isNew' => 'required|boolean',
            'role' => 'required|in:student,teacher',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required_if:role,teacher|string|max:255',
            'experience' => 'required_if:role,teacher|string|max:255',
            'courses' => 'array|max:500',
            'courses.*' => 'integer',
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

        $isTeacher = $user->role === 'instructor';
        if (! $isTeacher) {
            $this->enroll($user, $form['courses'] ?? []);
        }
        $status = match (true) {
            ! $isTeacher, (bool) $user->is_approved => 'active',
            $user->rejection_reason !== null => 'rejected',
            default => 'pending',
        };

        return response()->json([
            'status' => $status,
            'reason' => $status === 'rejected' ? (string) $user->rejection_reason : '',
            'address' => $status === 'active' ? $this->makeAddress($user) : null,
        ]);
    }

    /* GET /site-door/{token} */
    public function enter(Request $request, string $token): RedirectResponse
    {
        $user = User::find(Cache::pull(self::key($token)));
        $dashboard = self::DASHBOARDS[$user?->role] ?? null;

        // Used already or too late. The sign-in page of the website has a button for a new one
        if (! $dashboard || ($user->role === 'instructor' && ! $user->is_approved)) {
            return redirect()->away(config('website.url').'/sign-in');
        }

        Auth::logout();
        $request->session()->invalidate(); // nothing of who was signed in here before
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($dashboard)->withHeaders(['Cache-Control' => 'no-store', 'Referrer-Policy' => 'no-referrer']);
    }

    private function create(string $account, array $form): User
    {
        $isTeacher = $form['role'] === 'teacher';

        return DB::transaction(function () use ($account, $form, $isTeacher) {
            $user = User::create([
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'],
                'password' => Str::random(40), // they sign in on the website, not here
                'role' => $isTeacher ? 'instructor' : 'student',
                'is_approved' => ! $isTeacher,
                'specialization' => $form['subject'] ?? null,
                'years_experience' => $form['experience'] ?? null,
            ]);
            $user->markEmailAsVerified(); // as after signing up here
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

    /* What the student bought on the website, with a confirmed payment */
    private function enroll(User $user, array $courses): void
    {
        foreach (Course::whereIn('id', $courses)->pluck('id') as $id) {
            Enrollment::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $id],
                ['status' => Enrollment::STATUS_APPROVED, 'enrolled_at' => now()]
            );
        }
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
