<?php

namespace App\Site;

use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/* The orders of the website. The admin looks for the payment and confirms it: then the student is in the
   course, and the teacher sees the student */
class OrderController
{
    public const STATUSES = [
        'pending' => ['যাচাই বাকি', 'To check'],
        'confirmed' => ['নিশ্চিত', 'Confirmed'],
        'cancelled' => ['বাতিল', 'Cancelled'],
    ];

    public function index(Request $request, string $status = 'pending'): View
    {
        try {
            $answer = $this->website()->get('/orders', ['status' => $status, 'page' => max(1, $request->integer('page', 1))]);
        } catch (ConnectionException) {
            $answer = null;
        }
        if (! $answer?->successful() || ! is_array($answer->json('items'))) {
            return view('site.website.offline', ['problem' => config('website.url') === '' || config('website.key') === '' ? 'settings' : 'connection']);
        }

        return view('site.website.orders', [
            'status' => $status,
            'orders' => $answer->json('items'),
            'page' => $answer->json('page'),
            'pages' => $answer->json('pages'),
            'time' => fn (string $time) => Carbon::parse($time)->timezone(config('website.timezone'))->format('M j, Y g:i A'),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $form = $request->validate(['status' => ['required', Rule::in(array_keys(self::STATUSES))]]);
        try {
            $answer = $this->website()->put("/orders/$id", $form);
        } catch (ConnectionException) {
            $answer = null;
        }

        if ($answer?->successful()) {
            ToastMagic::success(AdminLanguage::pick('সেভ হয়েছে', 'Saved'));
        } else {
            $message = $answer?->json('message');
            ToastMagic::error(is_array($message)
                ? AdminLanguage::pick($message['bn'], $message['en'])
                : AdminLanguage::pick('ওয়েবসাইট সাড়া দিচ্ছে না', 'The website does not answer'));
        }

        return back();
    }

    private function website(): PendingRequest
    {
        return Http::baseUrl(config('website.url').'/api/admin')
            ->withHeaders(['X-Dashboard-Key' => config('website.key')])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(20);
    }
}
