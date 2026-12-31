<?php

namespace App\Site;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

/* The office (WEBSITE_OFFICE_EMAIL) hears about everybody who signs up or in, on the website and in the dashboard,
   and about every order and message of the website */
class OfficeNotice
{
    private const KINDS = [
        'welcome' => ['office-signed-up', 'student'],
        'welcome-teacher' => ['office-signed-up', 'teacher'],
        'signed-in-student' => ['office-signed-in', 'student'],
        'signed-in-teacher' => ['office-signed-in', 'teacher'],
        'signed-in-admin' => ['office-signed-in', 'admin'],
    ];

    /* $kind and $details are the ones of the email to the person: SiteMail.php */
    public static function send(string $kind, array $details): void
    {
        if (! isset(self::KINDS[$kind])) {
            return;
        }
        [$notice, $role] = self::KINDS[$kind];
        self::toOffice($notice, [
            'link' => config('website.url').'/ppi-admin',
            'visit' => ['name' => $details['name'], 'role' => ucfirst($role)] + ($details['visit'] ?? []),
        ] + $details);
    }

    /* POST /api/site/orders: the website has a new order */
    public function order(Request $request): JsonResponse
    {
        $form = $request->validate([
            'number' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'courses' => 'required|array|max:100',
            'courses.*' => 'string|max:300',
            'total' => 'required|numeric|min:0',
            'method' => 'required|in:cash,eps,bkash,free',
            'status' => 'required|in:pending,confirmed',
            'account' => 'nullable|string|regex:/^[a-f0-9]{24}$/D',
            'courseIds' => 'array|max:100',
            'courseIds.*' => 'integer',
            'places' => 'array|max:100', // what the student chose for each course
            'places.*.courseId' => 'required|integer',
            'places.*.mode' => 'nullable|string|max:20',
            'places.*.batch' => 'nullable|string|max:20',
            'language' => 'nullable|in:en,bn',
            'paid' => 'array', // the order as OrderPayments.php needs it
            ...OrderPayments::rules('paid'),
        ]);
        $student = $form['status'] === 'confirmed' ? OrderedCourses::findStudent($form['account'] ?? '') : null;
        if ($student) {
            OrderSync::without(fn () => OrderedCourses::open($student, $form['courseIds'] ?? [], $form['places'] ?? []));
            if ($form['paid'] ?? null) {
                OrderPayments::add($student, $form['paid']);
            }
        }
        self::toOffice('office-order', [
            'name' => $form['name'],
            'email' => $form['email'],
            'link' => config('website.url')."/admin/website/orders/{$form['status']}",
            'rows' => [
                count($form['courses']) === 1 ? 'Course' : 'Courses' => implode(', ', $form['courses']),
                'Order' => $form['number'],
                'Total' => '৳'.number_format($form['total']),
                'Payment' => ['cash' => 'Cash at the campus', 'eps' => 'Online (EPS)', 'bkash' => 'bKash', 'free' => 'Free course'][$form['method']],
                'Status' => $form['status'] === 'pending' ? 'Waiting for the money' : 'Confirmed',
                'Name' => $form['name'],
                'Mobile' => $form['phone'],
            ],
        ]);
        PersonNotice::order($form['status'], $form, $student);

        return response()->json([]);
    }

    /* POST /api/site/messages: somebody wrote in the form of the contact page. Who gave an email address gets a thank you */
    public function message(Request $request): JsonResponse
    {
        $form = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/D'],
            'email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:3000',
            'language' => 'nullable|in:en,bn',
        ]);
        self::toOffice('office-message', [
            'name' => $form['name'],
            'email' => $form['email'] ?? null,
            'link' => "tel:+88{$form['phone']}",
            'rows' => ['Message' => $form['message'], 'Subject' => $form['subject'], 'Name' => $form['name'], 'Mobile' => $form['phone']],
        ], config('website.contact_email'));

        if (isset($form['email'])) {
            self::mail($form['email'], 'message-received', [
                'name' => $form['name'],
                'email' => $form['email'],
                'language' => $form['language'] ?? 'en',
                'link' => config('website.url').'/courses',
                'message' => $form['message'],
            ]);
        }

        return response()->json([]);
    }

    /* A new teacher sent the form. The number and the files stay in the dashboard: an email is not the place for them */
    public static function teacherForm(User $teacher): void
    {
        self::toOffice('office-teacher-form', [
            'name' => $teacher->name,
            'email' => $teacher->email,
            'link' => config('website.url')."/admin/instructors/$teacher->id",
            'rows' => ['Name' => $teacher->name, 'Mobile' => $teacher->phone, 'Subject' => $teacher->specialization],
        ]);
    }

    /* $office is WEBSITE_OFFICE_EMAIL when nothing else is said */
    private static function toOffice(string $notice, array $details, ?string $office = null): void
    {
        $office ??= config('website.office_email');
        if ($office !== '') {
            self::mail($office, $notice, ['language' => 'en', 'office' => $office] + $details);
        }
    }

    /* The work goes on when an email can not be sent */
    public static function mail(string $to, string $kind, array $details): void
    {
        try {
            Mail::to($to)->send(new SiteMail($kind, $details));
        } catch (Throwable $error) {
            report($error);
        }
    }
}
