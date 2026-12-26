<?php

namespace App\Site;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

/* The website sends its emails through the dashboard: the email account is only in Settings > SMTP here */
class MailController
{
    /* POST /api/site/mail/reset-password */
    public function resetPassword(Request $request): JsonResponse
    {
        $form = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'language' => 'required|in:en,bn',
            'minutes' => 'required|integer|min:1',
            // Only to our own website, whoever asks
            'link' => ['required', 'string', 'max:500', 'starts_with:'.config('website.url').'/sign-in?'],
        ]);

        // "log" and "array" send nothing: better an error than a visitor who waits for an email
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            return response()->json(['message' => 'No email account in Settings > SMTP'], 503);
        }

        try {
            Mail::to($form['email'])->send(new ResetPasswordMail($form));
        } catch (Throwable $error) {
            report($error);

            return response()->json(['message' => 'The email was not sent: '.$error->getMessage()], 502);
        }

        return response()->json([]);
    }
}
