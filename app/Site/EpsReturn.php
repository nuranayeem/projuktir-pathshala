<?php

namespace App\Site;

use App\Models\Payment;
use App\Services\PaymentGateways\EpsGatewayService;
use Closure;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/* EPS sends the student back to /payment/eps/callback. Anybody can open that address, so what stands in it says
   nothing about the money: only the answer of EPS counts (EpsPayments.php). EduEx continues after that. */
class EpsReturn
{
    public function __construct(private EpsGatewayService $eps) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (is_string($request->input('order_id')) && $request->is('api/*eps*')) {
            $request->merge(['order_id' => EpsPayments::makeNumber($request->input('order_id'))]); // the app has the old number
        }
        if (! $request->is('payment/eps/callback')) {
            return $next($request);
        }

        $number = $request->input('MerchantTransactionId') ?? $request->input('merchantTransactionId') ?? $request->input('order_id');
        $number = is_string($number) ? $number : '';

        // A form from another website comes without the cookie of who is signed in, a new address has it
        if ($request->isMethod('post')) {
            return redirect()->route('payment.eps.callback', ['MerchantTransactionId' => $number], 303);
        }

        // The same address opened twice at the same moment is one payment
        return Cache::lock('site.eps.'.hash('sha256', $number), 90)->block(30, fn () => $this->finish($request, $next, $number));
    }

    private function finish(Request $request, Closure $next, string $number): Response
    {
        $payment = $number === '' ? null : Payment::where('eps_merchant_transaction_id', $number)->first();
        if (! $payment) {
            ToastMagic::error('EPS payment record not found.');

            return redirect()->route('courses');
        }

        $owner = $payment->user_id ?? $payment->enrollment?->user_id;
        $isOwner = $owner !== null && Auth::id() === (int) $owner;
        if ($payment->status === Payment::STATUS_COMPLETED) {
            return $isOwner ? redirect()->route('student.dashboard') : $this->signIn();
        }

        try {
            $answer = $this->eps->checkPaymentStatus($number);
        } catch (\Throwable $error) {
            Log::warning("EPS: no answer about the payment $number: {$error->getMessage()}");
            $answer = [];
        }
        $status = strtolower($answer['Status'] ?? '');

        if ($status !== 'success' && ! preg_match('/^(fail|cancel|declin|expire)/', $status)) {
            ToastMagic::warning('We could not confirm your payment yet. If you have paid, please contact us.');

            return redirect()->route($isOwner ? 'student.dashboard' : 'courses');
        }

        // EduEx reads these, so they come from EPS and not from the visitor
        $request->query->replace([
            'MerchantTransactionId' => $number,
            'Status' => $status === 'success' ? 'success' : 'failed',
            'EPSTransactionId' => $answer['EPSTransactionId'] ?? null,
        ]);
        $response = $next($request);

        // EduEx signs in the student of the payment. Who was not signed in before does it with the password
        if ($status === 'success' && ! $isOwner) {
            Auth::logout();
            $request->session()->invalidate();

            return $this->signIn();
        }

        return $response;
    }

    private function signIn(): Response
    {
        return config('website.url') !== '' ? redirect()->away(config('website.url').'/sign-in') : redirect()->route('login');
    }
}
