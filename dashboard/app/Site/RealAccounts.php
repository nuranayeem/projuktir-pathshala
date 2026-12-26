<?php

namespace App\Site;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/* Students and teachers need a real Gmail address and mobile number. The website checks it
   (server/src/utils/checkForm.js has the same rules), but the dashboard and the API of its apps have doors of
   their own to sign up and to sign in: here they get the same rules. The staff keeps its own addresses. */
class RealAccounts
{
    private const SIGN_UP = ['register', 'become-instructor', 'api/auth/register', 'api/instructor/auth/register'];

    private const SIGN_IN = ['login', 'api/auth/login', 'api/instructor/auth/login'];

    private const GMAIL = 'Only a real Gmail address (name@gmail.com) can be used.';

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && config('website.url') !== '') {
            $email = $request->input('email');

            if ($request->is(self::SIGN_UP)) {
                self::check(self::isGmail($email), 'email', self::GMAIL);
                self::check(! $request->filled('phone') || self::isRealPhone($request->input('phone')), 'phone', 'Enter a real mobile number.');
            }
            if ($request->is(self::SIGN_IN) && ! self::isGmail($email) && is_string($email)) {
                self::check(! User::where('email', $email)->where('role', '!=', 'admin')->exists(), 'email', self::GMAIL);
            }
        }

        return $next($request);
    }

    /* 6 to 30 letters and digits, with single dots between them */
    public static function isGmail(mixed $email): bool
    {
        return is_string($email) && preg_match('/^[a-z0-9](\.?[a-z0-9]){5,29}@gmail\.com$/iD', trim($email)) === 1;
    }

    /* A mobile number of Bangladesh, but not 01711111111 or 01712345678 */
    public static function isRealPhone(mixed $phone): bool
    {
        if (! is_string($phone) || ! preg_match('/^(\+?88)?(01[3-9]\d{8})$/D', str_replace([' ', '-'], '', $phone), $parts)) {
            return false;
        }
        $end = substr($parts[2], -8);

        return ! preg_match('/(\d)\1{6}/', $parts[2]) && ! str_contains('0123456789', $end) && ! str_contains('9876543210', $end);
    }

    private static function check(bool $isGood, string $field, string $message): void
    {
        if (! $isGood) {
            throw ValidationException::withMessages([$field => $message]);
        }
    }
}
