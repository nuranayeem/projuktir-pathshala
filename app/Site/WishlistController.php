<?php

namespace App\Site;

use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

/* /student/wishlist: the courses whose heart the student clicked on the website. The list is in the account of
   the website (server/src/controllers/wishlistController.js), here is only the page */
class WishlistController
{
    public function index(Request $request): View
    {
        $answer = $this->ask($request, 'get', 'wishlist');

        return view('site.wishlist', [
            // null: the website does not answer. Who never had an account there has an empty list
            'courses' => $answer === false ? [] : ($answer?->successful() ? $answer->json('items') : null),
            'website' => config('website.url'),
        ]);
    }

    public function remove(Request $request, int $course): RedirectResponse
    {
        $answer = $this->ask($request, 'delete', "wishlist/$course");
        if ($answer && $answer->successful()) {
            ToastMagic::success('Removed From Wishlist');
        } else {
            ToastMagic::error('The website does not answer. Please try again.');
        }

        return redirect()->route('student.wishlist');
    }

    /* Always the own list: the id comes from who is signed in. false: no account on the website */
    private function ask(Request $request, string $method, string $path): Response|false|null
    {
        $account = DB::table('site_accounts')->where('user_id', $request->user()->id)->value('website_id');
        if (! $account) {
            return false;
        }

        try {
            return Http::baseUrl(config('website.url').'/api/admin')
                ->withHeaders(['X-Dashboard-Key' => config('website.key')])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(20)
                ->$method("/users/$account/$path");
        } catch (ConnectionException) {
            return null;
        }
    }
}
