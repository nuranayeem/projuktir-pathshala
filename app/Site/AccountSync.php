<?php

namespace App\Site;

use App\Models\AccountDeletionRequest;
use App\Models\User;
use Illuminate\Support\Str;
use RuntimeException;

/* The name, email, mobile number and password of a student or teacher are on the website, where they sign in. A change
   here, by themselves or by the admin, goes there first: server/src/controllers/admin/accountController.js */
class AccountSync
{
    private const FIELDS = ['name', 'email', 'phone', 'password'];

    public static function updating(User $user): void
    {
        $changed = array_intersect_key($user->getDirty(), array_flip(self::FIELDS));
        $account = $changed ? WebsiteApi::accountOf($user->id) : null;
        if (! $account) {
            return;
        }
        $body = array_filter(array_intersect_key($changed, array_flip(['name', 'email', 'phone'])), filled(...));
        if (isset($changed['password'])) {
            $body['passwordHash'] = $changed['password'];
        }
        $answer = $body ? WebsiteApi::change('put', "/users/$account/account", $body) : [];

        // Not accepted, or an empty number: everybody has one there
        $old = $answer === null ? $changed : array_diff_key($changed, $body, ['password' => 1]);
        $user->setRawAttributes(array_intersect_key($user->getRawOriginal(), $old) + $user->getAttributes());
        if ($answer) {
            $user->forceFill(array_intersect_key($answer['user'] ?? [], $changed, $body)); // the number as 017…
        }
        if ($answer !== null && isset($changed['password'])) {
            $user->password = Str::random(40); // only one place has the password
        }
    }

    /* Deleted here: nobody can sign in with it any more. The error stops EduEx, which takes everything back */
    public static function deleting(User $user): void
    {
        $account = WebsiteApi::accountOf($user->id);
        if (! $account) {
            return;
        }
        $answer = WebsiteApi::send('delete', "/users/$account/account");
        if (! $answer?->successful() && $answer?->status() !== 404) {
            WebsiteApi::fail($answer);
            throw new RuntimeException('The website did not delete the account');
        }
    }

    /* EduEx has written "approved" already: the admin can try again */
    public static function keepRequest(AccountDeletionRequest $request): void
    {
        if ($request->user_id && User::whereKey($request->user_id)->exists()) {
            $request->update(['status' => 'pending', 'processed_by' => null, 'processed_at' => null]);
        }
    }
}
