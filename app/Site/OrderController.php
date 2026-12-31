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

    public const SORTS = [
        'newest' => ['নতুন আগে', 'Newest first'],
        'oldest' => ['পুরোনো আগে', 'Oldest first'],
        'total' => ['বেশি টাকা আগে', 'Highest amount first'],
    ];

    public const PAGE_SIZES = [20, 50, 100];

    /* status  one of STATUSES, or "all" */
    public function index(Request $request, string $status = 'pending'): View|RedirectResponse
    {
        $search = $request->query('search');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $sort = $request->query('sort');
        $sort = is_string($sort) && isset(self::SORTS[$sort]) ? $sort : 'newest';
        $limit = in_array($request->integer('limit'), self::PAGE_SIZES, true) ? $request->integer('limit') : self::PAGE_SIZES[0];
        $page = max(1, $request->integer('page', 1));

        try {
            $answer = $this->website()->get('/orders', array_filter([
                'status' => $status === 'all' ? '' : $status, 'search' => $search, 'sort' => $sort, 'limit' => $limit, 'page' => $page,
            ]));
        } catch (ConnectionException) {
            $answer = null;
        }
        if (! $answer?->successful() || ! is_array($answer->json('items'))) {
            return view('site.website.offline', ['problem' => config('website.url') === '' || config('website.key') === '' ? 'settings' : 'connection']);
        }

        $pages = (int) $answer->json('pages');
        // What stays in every link of the page
        $choice = array_filter(['search' => $search, 'sort' => $sort === 'newest' ? '' : $sort, 'limit' => $limit === self::PAGE_SIZES[0] ? 0 : $limit]);
        if ($page > 1 && $page > $pages) { // the last order of the last page was confirmed
            return redirect()->route('admin.website.orders', ['status' => $status, ...$choice, 'page' => max(1, $pages)]);
        }

        return view('site.website.orders', [
            'status' => $status,
            'search' => $search,
            'sort' => $sort,
            'limit' => $limit,
            'choice' => $choice,
            'orders' => $answer->json('items'),
            'total' => (int) $answer->json('total'),
            'first' => ($page - 1) * $limit + 1,
            'page' => $page,
            'pages' => $pages,
            'numbers' => self::pageNumbers($page, $pages),
            'time' => fn (string $time) => Carbon::parse($time)->timezone(config('website.timezone'))->format('M j, Y g:i A'),
        ]);
    }

    /* 1 … 4 5 6 … 12: the first, the last and the ones around this page. null is "…" */
    public static function pageNumbers(int $page, int $pages): array
    {
        $numbers = [];
        foreach (range(1, max(1, $pages)) as $number) {
            if ($number === 1 || $number === $pages || abs($number - $page) <= 1) {
                $numbers[] = $number;
            } elseif (end($numbers) !== null) {
                $numbers[] = null;
            }
        }

        return $numbers;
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
            OrderSync::without(fn () => $this->finish($answer->json('item') ?? [], $answer->json('before'), $answer->json('courses') ?? []));
            ToastMagic::success(AdminLanguage::pick('সেভ হয়েছে', 'Saved'));
        } else {
            $message = $answer?->json('message');
            ToastMagic::error(is_array($message)
                ? AdminLanguage::pick($message['bn'], $message['en'])
                : AdminLanguage::pick('ওয়েবসাইট সাড়া দিচ্ছে না', 'The website does not answer'));
        }

        return back();
    }

    /* The classes open or close at once, and the student gets an email. Nothing when the order was like this already
       $courses  all courses the student has now with a confirmed order: one may be in two orders */
    private function finish(array $order, ?string $before, array $courses): void
    {
        $status = $order['status'] ?? null;
        if (! $before || $before === $status) {
            return;
        }
        $student = OrderedCourses::findStudent($order['user'] ?? '');
        $ordered = array_column($order['items'], 'courseId');
        if ($before === 'confirmed') {
            OrderPayments::takeBack($order['number']);
        }
        if ($student && $status === 'confirmed') {
            OrderedCourses::open($student, $ordered, $order['items']);
            OrderPayments::add($student, $order, true);
        } elseif ($student && $before === 'confirmed') {
            OrderedCourses::close($student, array_diff($ordered, $courses));
        }
        if ($status !== 'pending') {
            PersonNotice::orderChanged($order, $student);
        }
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
