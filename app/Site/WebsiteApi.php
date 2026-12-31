<?php

namespace App\Site;

use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response as Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

/* What changes in the dashboard changes on the website at the same moment: AccountSync.php and OrderSync.php listen to
   the models and tell the API of the website. When it refuses or does not answer, nothing changes here either, so both
   are always the same. The person then sees why: as a middleware, this takes the place of the message of EduEx. */
class WebsiteApi
{
    private static ?string $problem = null;

    public function handle(Request $request, Closure $next): Response
    {
        self::$problem = null;
        OrderSync::reset();
        $this->checkPassword($request);
        $response = $next($request);

        if (self::$problem === null) {
            return $response;
        }
        if ($request->route()?->getName() === 'admin.account-deletions.approve') {
            AccountSync::keepRequest($request->route('accountDeletionRequest'));
        }
        if ($request->expectsJson() || ! $request->hasSession()) {
            return response()->json(['success' => false, 'message' => self::$problem], 422);
        }
        // EduEx says "Saved" before it knows
        app()->forgetInstance('ToastMagic');
        ToastMagic::clearResolvedInstance('ToastMagic');
        ToastMagic::error(self::$problem);

        return $response;
    }

    /* null when the website does not answer */
    public static function send(string $method, string $path, array $body = []): ?Answer
    {
        try {
            return Http::baseUrl(config('website.url').'/api/admin')
                ->withHeaders(['X-Dashboard-Key' => config('website.key')])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(20)
                ->$method($path, $body);
        } catch (ConnectionException) {
            return null;
        }
    }

    /* The same, for a change. null when it did not work: then the page says why */
    public static function change(string $method, string $path, array $body = []): ?array
    {
        $answer = self::send($method, $path, $body);
        if ($answer?->successful()) {
            return $answer->json() ?? [];
        }
        self::fail($answer);

        return null;
    }

    public static function fail(?Answer $answer): void
    {
        $field = collect($answer?->json('fields'))->first();
        $message = is_array($field) ? $field : $answer?->json('message');
        self::$problem = is_array($message) && isset($message['bn'], $message['en'])
            ? AdminLanguage::pick($message['bn'], $message['en'])
            : AdminLanguage::pick('ওয়েবসাইট সাড়া দিচ্ছে না, তাই কিছু বদলানো হয়নি', 'The website does not answer, so nothing was changed');
    }

    /* The id of the account on the website. null: who the admin added here has none */
    public static function accountOf(?int $user): ?string
    {
        return $user && config('website.url') !== '' ? DB::table('site_accounts')->where('user_id', $user)->value('website_id') : null;
    }

    /* A new password: the old one is on the website. When it is right, EduEx finds it right too */
    private function checkPassword(Request $request): void
    {
        $old = $request->input('current_password');
        $hasNew = $request->filled('password') || $request->filled('new_password');
        if (! $hasNew || ! is_string($old) || $old === '' || $request->isMethod('get')) {
            return;
        }
        $user = $request->user() ?? $request->user('sanctum');
        $account = self::accountOf($user?->id);
        if ($account && (self::change('post', "/users/$account/check-password", ['password' => $old])['isRight'] ?? false)) {
            $user->password = Hash::make($old);
            $user->syncOriginalAttribute('password'); // not a change that would be saved
        }
    }
}
