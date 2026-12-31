<?php

namespace App\Site;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

/* The website sends its emails through the dashboard: the email account is only set here */
class MailController
{
    /* POST /api/site/mail/{kind}: a kind of SiteMail */
    public function send(Request $request, string $kind): JsonResponse
    {
        $form = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'language' => 'required|in:en,bn',
            // Only to our own website, whoever asks
            'link' => ['required', 'string', 'max:500', 'starts_with:'.config('website.url').'/'],
            'minutes' => (in_array($kind, ['reset-password', 'verify-email'], true) ? 'required' : 'nullable').'|integer|min:1',
            'visit' => 'array:course,place,device',
            'visit.*' => 'nullable|string|max:200',
        ]);

        // "log" and "array" send nothing: better an error than a visitor who waits for an email
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            return response()->json(['message' => 'There is no way to send emails: MAIL_MAILER, or Settings > SMTP'], 503);
        }

        OfficeNotice::send($kind, $form);
        try {
            Mail::to($form['email'])->send(new SiteMail($kind, $form));
        } catch (Throwable $error) {
            report($error);

            return response()->json(['message' => 'The email was not sent: '.$error->getMessage()], 502);
        }

        return response()->json([]);
    }
}
