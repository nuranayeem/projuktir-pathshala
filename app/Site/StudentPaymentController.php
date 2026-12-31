<?php

namespace App\Site;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/* "Transaction" of the student, in place of the one of EduEx (Student\PaymentsController):

   - its search found the payments of other students too
   - EPS was not in the list of methods, and "Total Paid" counted money that was given back
   - the times are the ones of Bangladesh
   - every payment has a receipt to print or save */
class StudentPaymentController
{
    private const METHODS = [
        '' => 'All methods',
        Payment::PAYMENT_METHOD_EPS => 'EPS',
        Payment::PAYMENT_METHOD_BKASH => 'bKash',
        Payment::PAYMENT_METHOD_OFFLINE => 'Cash',
    ];

    private const STATUSES = [
        '' => 'All statuses',
        Payment::STATUS_PENDING => 'Pending',
        Payment::STATUS_COMPLETED => 'Completed',
        Payment::STATUS_FAILED => 'Failed',
        Payment::STATUS_REFUNDED => 'Refunded',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $method = $this->choice($request, 'method', self::METHODS);
        $status = $this->choice($request, 'status', self::STATUSES);
        $search = $request->query('search');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $like = '%'.addcslashes($search, '%_\\').'%';

        $own = Payment::whereHas('enrollment', fn ($query) => $query->where('user_id', $user->id));
        $payments = (clone $own)
            ->with(['enrollment.course:id,title', 'coupon'])
            ->when($method, fn ($query) => $query->where('payment_method', $method))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(fn ($either) => $either
                ->where('transaction_id', 'like', $like)
                ->orWhereHas('enrollment.course', fn ($course) => $course->where('title', 'like', $like))))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(20)->withQueryString();
        $orders = $this->orderNumbers($payments->getCollection()->modelKeys());
        $payments->getCollection()->each(function (Payment $payment) use ($orders) {
            $payment->order_number = $orders[$payment->id] ?? null;
            $payment->receipt_link = $payment->receipt_url ?? ($this->hasReceipt($payment) ? route('student.payments.receipt', $payment->id) : null);
            $payment->course_title = $payment->enrollment?->course?->title ?? 'Unknown Course';
            $payment->status_label = self::STATUSES[$payment->status];
            $payment->method_label = self::METHODS[$payment->payment_method] ?? ucfirst($payment->payment_method);
            $payment->created_at = $payment->created_at?->timezone(config('website.timezone')); // only for this page
        });

        $numbers = (clone $own)->toBase()->selectRaw('status, count(*) as number, sum(amount) as money')->groupBy('status')->get()->keyBy('status');
        $count = fn (string $name) => (int) ($numbers[$name]->number ?? 0);

        return view('site.student-payments', [
            'money' => self::money(...),
            'user' => $user,
            'payments' => $payments,
            'summary' => [
                'total_payments' => (int) $numbers->sum('number'),
                'completed_payments' => $count(Payment::STATUS_COMPLETED),
                'pending_payments' => $count(Payment::STATUS_PENDING),
                'failed_payments' => $count(Payment::STATUS_FAILED),
                'refunded_payments' => $count(Payment::STATUS_REFUNDED),
                'total_amount' => (float) ($numbers[Payment::STATUS_COMPLETED]->money ?? 0),
            ],
            'methodFilter' => $method,
            'statusFilter' => $status,
            'searchTerm' => $search,
            'methodOptions' => self::METHODS,
            'statusOptions' => self::STATUSES,
        ]);
    }

    /* The page to print or to save as a PDF, only for who paid */
    public function receipt(Request $request, int $payment): View
    {
        $payment = Payment::with(['enrollment.course:id,title', 'enrollment.user'])
            ->whereHas('enrollment', fn ($query) => $query->where('user_id', $request->user()->id))->findOrFail($payment);
        abort_unless($this->hasReceipt($payment), 404);

        return view('site.receipt', [
            'payment' => $payment,
            'student' => $payment->enrollment->user,
            'roll' => Roll::of($payment->enrollment->user_id),
            'number' => $this->orderNumbers([$payment->id])[$payment->id] ?? "#{$payment->id}",
            'method' => self::METHODS[$payment->payment_method] ?? ucfirst($payment->payment_method),
            'time' => $payment->created_at->timezone(config('website.timezone'))->format('j F Y, g:i A'),
            'money' => self::money(...),
        ]);
    }

    private function hasReceipt(Payment $payment): bool
    {
        return in_array($payment->status, [Payment::STATUS_COMPLETED, Payment::STATUS_REFUNDED], true);
    }

    /* { id of the payment: PP-644910 } for what was bought on the website */
    private function orderNumbers(array $payments): Collection
    {
        return DB::table('site_order_payments')->whereIn('payment_id', $payments)->pluck('order_number', 'payment_id');
    }

    /* ৳1,990, and ৳466.50 when it is not a whole number */
    private static function money(float|string $amount): string
    {
        return currency_format($amount, (float) $amount === floor((float) $amount) ? 0 : 2, 'symbol');
    }

    /* null when nothing right was chosen */
    private function choice(Request $request, string $field, array $choices): ?string
    {
        $value = $request->query($field);

        return is_string($value) && $value !== '' && isset($choices[$value]) ? $value : null;
    }
}
