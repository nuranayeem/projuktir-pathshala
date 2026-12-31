<?php

namespace App\Site;

use App\Models\CourseCategory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response as WebsiteResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

/* The "Website" pages of the admin area: every text and picture of the website, from the header to
   the footer. The content stays in the API of the website, which also checks it. The secret key is
   only used here on the server, the browser never gets it. */
class WebsiteController
{
    /* A page to look at, for the pages that have many addresses */
    private const EXAMPLES = ['/courses/…' => '/courses/1', '/legal/…' => '/legal/terms'];

    /* The lists besides the sections. "title" is the field that names an item */
    private const LISTS = [
        'reviews' => ['name' => ['bn' => 'শিক্ষার্থীদের রিভিউ', 'en' => 'Student reviews'], 'title' => 'name', 'image' => 'image', 'address' => '/reviews'],
        'stories' => ['name' => ['bn' => 'সফলতার গল্প', 'en' => 'Success stories'], 'title' => 'title', 'image' => 'image', 'address' => '/success-stories'],
        'offers' => ['name' => ['bn' => 'অফার ও কুপন', 'en' => 'Offers and coupons'], 'title' => 'name', 'image' => 'photo', 'address' => '/offers'],
        'seminars' => ['name' => ['bn' => 'ফ্রি সেমিনার', 'en' => 'Free seminars'], 'title' => 'title', 'image' => null, 'address' => '/seminars'],
    ];

    /* The dashboard has its own pages for these */
    private const IN_DASHBOARD = ['courseCategories', 'blogCategories'];

    private ?array $siteContent = null;

    public function index(): View
    {
        return $this->show(fn () => view('site.website.index', ['groups' => $this->groups()]));
    }

    /* ?page=about: a section can be on more than one page */
    public function section(Request $request, string $id): View
    {
        return $this->show(function () use ($request, $id) {
            $pages = $this->groups()->filter(fn ($group) => $group['parts']->contains('id', $id));
            $page = $pages->firstWhere('id', $request->query('page')) ?? $pages->first();
            abort_unless($page, 404);

            return view('site.website.section', [
                'page' => $page,
                'section' => $page['parts']->firstWhere('id', $id),
                'address' => config('website.url').($page['address'] ?? '/'),
                'editor' => [
                    ...$this->read("/sections/$id"),
                    'save' => route('admin.website.api', "sections/$id"),
                    ...$this->editorSettings(),
                ],
            ]);
        });
    }

    public function items(string $list): View
    {
        return $this->show(fn () => view('site.website.items', [
            'list' => $list,
            'settings' => self::LISTS[$list],
            'items' => match ($list) {
                'stories' => array_map(fn ($item) => $this->storyTags($item), $this->read('/stories')['items']),
                'seminars' => array_map(fn ($item) => $this->seminarTags($item), $this->read('/seminars')['items']),
                default => $this->read("/$list")['items'],
            },
            'address' => config('website.url').self::LISTS[$list]['address'],
        ]));
    }

    /* The form of one item, or of a new one */
    public function item(string $list, ?string $id = null): View
    {
        return $this->show(fn () => view('site.website.item', [
            'list' => $list,
            'settings' => self::LISTS[$list],
            'isNew' => $id === null,
            'address' => config('website.url').self::LISTS[$list]['address'],
            'editor' => [
                'list' => $list,
                'content' => $id === null ? null : $this->storyCategory($list, $this->read("/$list/".rawurlencode($id))['item']),
                'save' => route('admin.website.api', $id === null ? $list : "$list/$id"),
                'back' => route('admin.website.items', $list),
                ...$this->editorSettings(),
            ],
        ]));
    }

    /* A new course category from the form of a video: { en, bn }. A name that is there already is taken */
    public function addCategory(Request $request): JsonResponse
    {
        $english = Str::squish((string) $request->input('en'));
        $bangla = Str::squish((string) $request->input('bn')) ?: $english;
        $slug = Str::limit(Str::slug($english), 60, '');
        if ($slug === '' || mb_strlen($english) > 100 || mb_strlen($bangla) > 100) {
            return response()->json(['message' => ['bn' => 'ক্যাটাগরির ইংরেজি নাম লিখুন', 'en' => 'Write the English name of the category']], 422);
        }

        $isSame = fn (?string $name) => in_array(Str::lower((string) $name), [Str::lower($english), Str::lower($bangla)], true);
        $details = SiteDetail::allOf('course-category');
        $category = CourseCategory::orderBy('id')->get()->first(fn ($item) => $item->slug === $slug
            || $isSame($item->name) || $isSame($details[$item->id]['name_en'] ?? null));
        if (! $category) {
            $category = CourseCategory::create([
                'name' => $bangla, 'slug' => $slug, 'is_active' => true,
                'display_order' => (int) CourseCategory::max('display_order') + 1,
            ]);
            SiteDetail::store('course-category', $category->id, ['name_en' => $english]);
        } elseif (! $category->is_active) {
            $category->update(['is_active' => true]); // only an active one is on the website
        }

        return response()->json(['value' => $category->slug, 'text' => AdminLanguage::pick($category->name, $details[$category->id]['name_en'] ?? $english)]);
    }

    /* An older video has only a course: it is in the category of that */
    private function storyCategory(string $list, array $item): array
    {
        if ($list !== 'stories' || ($item['category'] ?? '') !== '') {
            return $item;
        }
        $course = collect(app(SiteContent::class)->get()['courses'])->firstWhere('id', $item['courseId'] ?? null);

        return [...$item, 'category' => $course['category'] ?? ''];
    }

    /* What the list shows of a video: its category, and when there is no video yet */
    private function storyTags(array $item): array
    {
        $this->siteContent ??= app(SiteContent::class)->get();
        $course = collect($this->siteContent['courses'])->firstWhere('id', $item['courseId'] ?? null);
        $category = collect($this->siteContent['courseCategories'])->firstWhere('id', ($item['category'] ?? '') ?: ($course['category'] ?? null));

        return [
            ...$item,
            'image' => ($item['image'] ?? '') ?: $this->youTubePhoto($item['video'] ?? ''),
            'tag' => $category ? $this->name($category['name']) : null,
            'isMissing' => ($item['video'] ?? '') === '',
        ];
    }

    /* Date and auto-expiry badge on the dashboard seminars list */
    private function seminarTags(array $item): array
    {
        $tz = config('website.timezone');
        $date = ! empty($item['date']) ? Carbon::parse($item['date'])->timezone($tz) : null;
        $cutoff = ! empty($item['removeAfter']) ? Carbon::parse($item['removeAfter'])->timezone($tz) : $date;
        $isExpired = $cutoff !== null && $cutoff->isPast();

        return [
            ...$item,
            'tag' => $date ? $date->format('j M, g:i A') : null,
            'isExpired' => $isExpired,
        ];
    }

    private function youTubePhoto(string $link): string
    {
        $isFound = preg_match('~^https?://(?:www\.|m\.)?(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/))([\w-]{11})~', $link, $parts);

        return $isFound ? "https://i.ytimg.com/vi/{$parts[1]}/hqdefault.jpg" : '';
    }

    /* The editor sends its changes here, and they go on to the website with the secret key.
       Only the addresses of the route are possible (SiteServiceProvider) */
    public function api(Request $request, string $path): Response
    {
        try {
            $website = $this->website();

            if ($path === 'media') {
                $file = $request->file('file');
                if (! $file?->isValid()) {
                    return $this->problem([
                        'bn' => 'ফাইলটি আপলোড হয়নি। হয়তো ফাইলটি বেশি বড়।',
                        'en' => 'The file was not uploaded. Maybe it is too big.',
                    ], 422);
                }
                $answer = $website->timeout(120)
                    ->attach('file', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName(), [
                        'Content-Type' => $file->getMimeType(),
                    ])
                    ->post('/media');
            } elseif ($request->isMethod('get')) {
                $answer = $website->get("/$path");
            } else {
                // The text as the browser sent it: PHP would change empty texts and lists
                $answer = $website->withBody($request->getContent() ?: '{}')->send($request->method(), "/$path");
            }
        } catch (ConnectionException) {
            return $this->problem([
                'bn' => 'ওয়েবসাইট সাড়া দিচ্ছে না। একটু পরে আবার চেষ্টা করুন।',
                'en' => 'The website does not answer. Try again a little later.',
            ], 502);
        }

        if (! $request->isMethod('get')) {
            WebsiteTexts::forget(); // the pages to sign in show them too
        }

        if ($answer->status() === 413) {
            return $this->problem([
                'bn' => 'ফাইলটি বেশি বড়। ছোট একটি ফাইল দিন, ভিডিওর জন্য ইউটিউব লিংক দিন।',
                'en' => 'The file is too big. Use a smaller one, or a YouTube link for a video.',
            ], 413);
        }
        if ($answer->json() === null) {
            return $this->problem([
                'bn' => 'ওয়েবসাইট থেকে ঠিক উত্তর আসেনি।',
                'en' => 'The website did not give a right answer.',
            ], 502);
        }

        return response($answer->body(), $answer->status())->header('Content-Type', 'application/json');
    }

    /* A page of the editor, or what to do when the website does not answer */
    private function show(callable $makeView): View
    {
        if (config('website.url') === '' || config('website.key') === '') {
            return view('site.website.offline', ['problem' => 'settings']);
        }

        try {
            return $makeView();
        } catch (ConnectionException) {
            return view('site.website.offline', ['problem' => 'connection']);
        }
    }

    /* The header, the pages and the footer, with everything the first page shows */
    private function groups(): Collection
    {
        $groups = collect($this->read('/layout')['groups']);
        $names = $groups->pluck('name', 'id');
        // Where a section is used: [partners => [home, courses, …]]
        $uses = $groups->flatMap(fn ($group) => array_map(
            fn ($part) => ['id' => $part['id'] ?? '', 'page' => $group['id']],
            $group['parts']
        ))->groupBy('id');

        return $groups->map(function ($group) use ($names, $uses) {
            $path = $group['path'] ?? null;
            $parts = collect($group['parts'])
                ->reject(fn ($part) => in_array($part['id'] ?? '', self::IN_DASHBOARD, true))
                ->map(fn ($part) => isset($part['list'])
                    ? $this->listPart($part['list'])
                    : $this->sectionPart($part, $group['id'], $uses[$part['id']]->pluck('page')->map(fn ($id) => $names[$id])));

            return [
                ...$group,
                'address' => self::EXAMPLES[$path] ?? $path,
                'date' => $this->date($group['changedAt']),
                'parts' => $parts->values(),
            ];
        });
    }

    private function sectionPart(array $part, string $page, Collection $pages): array
    {
        $others = $pages->count() - 1;

        return [
            ...$part,
            'place' => "$page.{$part['id']}",
            'link' => route('admin.website.section', ['id' => $part['id'], 'page' => $page]),
            'date' => $this->date($part['changedAt']),
            'note' => $others > 0
                ? AdminLanguage::pick("আরও {$this->digits($others)}টি পেজে একই লেখা", "Same content on $others more ".($others === 1 ? 'page' : 'pages'))
                : null,
        ];
    }

    /* A list with its own forms: courses, reviews, batches … */
    private function listPart(string $list): array
    {
        if ($list === 'batches') {
            return [
                'id' => null,
                'name' => ['bn' => 'সব ব্যাচ', 'en' => 'All batches'],
                'place' => 'list-batches',
                'link' => route('admin.website.batches'),
                'date' => '',
                'note' => AdminLanguage::pick('যোগ, এডিট ও মুছুন', 'Add, edit and delete'),
                'canHide' => false,
                'isList' => true,
                'status' => 'live',
            ];
        }

        return [
            'id' => null,
            'name' => self::LISTS[$list]['name'] ?? array_combine(['bn', 'en'], config("site.$list.name")),
            'place' => "list-$list",
            'link' => isset(self::LISTS[$list])
                ? route('admin.website.items', $list)
                : route('admin.website.details.index', $list),
            'date' => '',
            'note' => AdminLanguage::pick('যোগ, এডিট ও মুছুন', 'Add, edit and delete'),
            'canHide' => false,
            'isList' => true,
            'status' => 'live',
        ];
    }

    private function date(?string $time): string
    {
        if (! $time) {
            return AdminLanguage::pick('এখনো হয়নি', 'Not yet');
        }
        $date = Carbon::parse($time)->timezone(config('website.timezone'));

        return AdminLanguage::pick($this->digits($date->locale('bn')->translatedFormat('j M Y')), $date->format('M j, Y'));
    }

    private function digits(string|int $text): string
    {
        return strtr((string) $text, array_combine(range(0, 9), ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']));
    }

    private function read(string $path): array
    {
        $answer = $this->website()->get($path);
        abort_if($answer->status() === 404, 404);

        if (! $this->isRight($answer)) {
            throw new ConnectionException("The website answered GET $path with {$answer->status()}");
        }

        return $answer->json();
    }

    private function isRight(WebsiteResponse $answer): bool
    {
        return $answer->successful() && is_array($answer->json());
    }

    private function website(): PendingRequest
    {
        return Http::baseUrl(config('website.url').'/api/admin')
            ->withHeaders(['X-Dashboard-Key' => config('website.key')])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(20);
    }

    /* What the editor needs besides the content */
    private function editorSettings(): array
    {
        $content = app(SiteContent::class)->get();
        $choices = fn ($items, $title) => collect($items)
            ->map(fn ($item) => ['value' => $item['id'], 'text' => $this->name($item[$title])])
            ->values();

        return [
            'website' => config('website.url'),
            'upload' => route('admin.website.api', 'media'),
            'newCategory' => $this->canAddCategories() ? route('admin.website.categories.store') : null,
            'choices' => [
                'courses' => $choices($content['courses'], 'title'),
                'posts' => $choices($content['posts'], 'title'),
                'categories' => $choices($content['courseCategories'], 'name'),
            ],
        ];
    }

    private function canAddCategories(): bool
    {
        $user = auth()->user();

        return $user->hasRole('super-admin') || $user->can('course_categories.manage');
    }

    private function name(array|string $text): string
    {
        return is_array($text) ? AdminLanguage::pick($text['bn'], $text['en']) : $text;
    }

    private function problem(array $message, int $status): Response
    {
        return response(['message' => $message], $status);
    }
}
