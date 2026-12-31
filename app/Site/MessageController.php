<?php

namespace App\Site;

use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/* "Messages": everything visitors send with a form of the website, and the answers by email */
class MessageController
{
    public const FOLDERS = [
        'inbox' => ['ইনবক্স', 'Inbox'],
        'drafts' => ['ড্রাফট', 'Drafts'],
        'scheduled' => ['শিডিউল', 'Scheduled'],
        'sent' => ['পাঠানো', 'Sent'],
    ];

    /* What is not sent is a draft again */
    private const STATUSES = ['drafts' => ['draft', 'failed'], 'scheduled' => ['scheduled', 'sending'], 'sent' => ['sent']];

    public const STATUS_NAMES = [
        'draft' => ['ড্রাফট', 'Draft'],
        'scheduled' => ['শিডিউল করা', 'Scheduled'],
        'sending' => ['পাঠানো হচ্ছে', 'Sending'],
        'sent' => ['পাঠানো হয়েছে', 'Sent'],
        'failed' => ['পাঠানো যায়নি', 'Not sent'],
    ];

    public const PAGE_SIZES = [20, 50, 100];

    public const FILE_TYPES = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'txt', 'csv', 'zip'];

    public const MOST_FILES = 5;

    /* Together, in MB. Gmail takes 25, and an email makes the files a third bigger */
    public const MOST_MEGABYTES = 15;

    /* The list is on the left, and the message that is chosen in it on the right */
    public function index(Request $request): View
    {
        return $this->page('inbox', $request);
    }

    /* Drafts, planned and sent answers */
    public function folder(Request $request, string $folder): View
    {
        return $this->page($folder, $request);
    }

    /* One message with its answers, beside the list it was chosen in
       ?reply=5  opens a draft or a planned answer in the form
       ?list=…   the folder, filters and page of the list: makeList() */
    public function show(Request $request, string $kind, string $id): View|RedirectResponse
    {
        $answer = MessageInbox::ask('get', "/inbox/$kind/$id");
        if ($answer?->status() === 404) {
            ToastMagic::error(AdminLanguage::pick('মেসেজটি আর নেই', 'This message is not there any more'));

            return redirect($this->listAddress($request));
        }
        if (! $answer?->successful() || ! is_array($answer->json('item'))) {
            return $this->offline();
        }
        $item = MessageInbox::describe([$answer->json('item')])[0];
        $replies = Reply::to($kind, $id)->oldest('id')->get();
        $open = $replies->first(fn (Reply $reply) => $reply->id === $request->integer('reply') && $reply->isOpen());

        ['folder' => $folder, 'query' => $query] = $this->readList($request);

        return $this->page($folder, $query, [
            'item' => $item,
            'replies' => $replies,
            'open' => $open,
            'chosenReply' => $request->integer('reply'),
            'people' => $this->findPeople(),
            'token' => (string) Str::uuid(),
        ]);
    }

    /* $message: what the right side needs, or nothing when no message is chosen */
    private function page(string $folder, Request $query, array $message = []): View
    {
        $list = $folder === 'inbox' ? $this->findMessages($query) : $this->findReplies($folder, $query);
        if (! $list) {
            return $this->offline();
        }
        $item = $message['item'] ?? null;
        if ($item && ! $item['isRead']) {
            // After reading the list, so it stays there also with "Only unread"
            MessageInbox::ask('put', "/inbox/{$item['kind']}/{$item['id']}", ['isRead' => true]);
            MessageInbox::forgetUnread();
            foreach ($list['items'] ?? [] as $place => $other) {
                if ($other['id'] === $item['id'] && $other['kind'] === $item['kind']) {
                    $list['items'][$place]['isRead'] = true;
                }
            }
            foreach (isset($list['unread']) ? [$item['kind'], 'all'] : [] as $name) {
                $list['unread'][$name] = max(0, ($list['unread'][$name] ?? 0) - 1);
            }
        }

        return view('site.website.messages', $message + $list + [
            'item' => null,
            'chosenReply' => 0,
            'folder' => $folder,
            'counts' => $this->countReplies(),
            'isLate' => Reply::isTimerLate(),
            'list' => http_build_query(['folder' => $folder, ...$list['choice'], 'page' => $list['page']]),
        ]);
    }

    /* null when the website does not answer */
    private function findMessages(Request $request): ?array
    {
        $kind = $request->query('kind');
        $kind = is_string($kind) && isset(MessageInbox::KINDS[$kind]) ? $kind : '';
        $search = $request->query('search');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $limit = in_array($request->integer('limit'), self::PAGE_SIZES, true) ? $request->integer('limit') : self::PAGE_SIZES[0];
        $page = max(1, $request->integer('page', 1));
        $isUnread = $request->boolean('unread');

        $ask = fn (int $page) => MessageInbox::ask('get', '/inbox', array_filter([
            'kind' => $kind, 'unread' => $isUnread ? 'true' : '', 'search' => $search, 'limit' => $limit, 'page' => $page,
        ]));
        $answer = $ask($page);
        $pages = (int) $answer?->json('pages');
        if ($page > 1 && $page > $pages) { // the last message of the last page was deleted
            $page = max(1, $pages);
            $answer = $ask($page);
        }
        if (! $answer?->successful() || ! is_array($answer->json('items'))) {
            return null;
        }
        $items = MessageInbox::describe($answer->json('items'));

        return [
            'items' => $items,
            'states' => $this->findStates($items),
            'unread' => $answer->json('unread'),
            'total' => (int) $answer->json('total'),
            'first' => ($page - 1) * $limit + 1,
            'numbers' => OrderController::pageNumbers($page, $pages),
            'choice' => array_filter([
                'kind' => $kind, 'unread' => $isUnread ? 1 : 0, 'search' => $search, 'limit' => $limit === self::PAGE_SIZES[0] ? 0 : $limit,
            ]),
            ...compact('kind', 'search', 'limit', 'page', 'pages'),
        ];
    }

    private function findReplies(string $folder, Request $request): array
    {
        $order = ['drafts' => ['updated_at', 'desc'], 'scheduled' => ['send_at', 'asc'], 'sent' => ['sent_at', 'desc']][$folder];
        $found = Reply::whereIn('status', self::STATUSES[$folder])->orderBy(...$order)->orderByDesc('id')
            ->paginate(self::PAGE_SIZES[0], page: max(1, $request->integer('page', 1)));

        return [
            'found' => $found,
            'choice' => [],
            'page' => $found->currentPage(),
            'pages' => $found->lastPage(),
            'numbers' => OrderController::pageNumbers($found->currentPage(), $found->lastPage()),
        ];
    }

    /* The list in ?list=… of the address of a message */
    private function readList(Request $request): array
    {
        $list = $request->query('list');
        parse_str(is_string($list) ? $list : '', $query);
        $folder = $query['folder'] ?? '';

        return ['folder' => is_string($folder) && isset(self::FOLDERS[$folder]) ? $folder : 'inbox', 'query' => Request::create('/', 'GET', $query)];
    }

    private function listAddress(Request $request): string
    {
        ['folder' => $folder, 'query' => $query] = $this->readList($request);
        $choice = Arr::except($query->query(), 'folder');

        return $folder === 'inbox' ? route('admin.website.messages', $choice) : route('admin.website.messages.folder', [$folder, ...Arr::only($choice, 'page')]);
    }

    private function messageAddress(Request $request, string $kind, string $id, ?int $reply = null): string
    {
        $list = $request->query('list');

        return route('admin.website.messages.show', [$kind, $id, ...array_filter(['list' => is_string($list) ? $list : '', 'reply' => $reply])]);
    }

    /* "Mark as unread": back in the list, because the page of the message marks it as read */
    public function unread(Request $request, string $kind, string $id): RedirectResponse
    {
        $isDone = MessageInbox::ask('put', "/inbox/$kind/$id", ['isRead' => false])?->successful();
        MessageInbox::forgetUnread();
        $this->tell($isDone);

        return redirect($this->listAddress($request));
    }

    public function destroy(Request $request, string $kind, string $id): RedirectResponse
    {
        $answer = MessageInbox::ask('delete', "/inbox/$kind/$id");
        $isDone = $answer?->successful() || $answer?->status() === 404;
        if ($isDone) {
            Reply::to($kind, $id)->where('status', '!=', 'sending')->get()->each->delete();
            MessageInbox::forgetUnread();
        }
        $this->tell($isDone, ['মুছে ফেলা হয়েছে', 'Deleted']);

        return $isDone ? redirect($this->listAddress($request)) : back();
    }

    /* action  draft, send or schedule
       reply   the id of the draft or planned answer that changes, or nothing for a new one
       keep    the numbers of its files that stay */
    public function reply(Request $request, string $kind, string $id): RedirectResponse
    {
        $isDraft = $request->input('action') === 'draft';
        $must = $isDraft ? 'nullable' : 'required';
        $form = $request->validate([
            'action' => 'required|in:draft,send,schedule',
            'reply' => 'nullable|integer',
            'token' => 'required|uuid',
            'sender' => ['required', Rule::in(['team', ...$this->findPeople()->flatten()->pluck('id')->map(strval(...))])],
            'to' => "$must|email|max:255",
            'subject' => "$must|string|max:200",
            'body' => "$must|string|max:20000",
            'send_at' => 'required_if:action,schedule|nullable|date_format:Y-m-d\TH:i',
            'keep' => 'array',
            'keep.*' => 'integer',
            'files' => 'array|max:'.self::MOST_FILES,
            'files.*' => 'file|extensions:'.implode(',', self::FILE_TYPES),
        ], $this->problems());
        $sendAt = $form['action'] === 'schedule' ? $this->readTime($form['send_at']) : null;

        $answer = MessageInbox::ask('get', "/inbox/$kind/$id");
        if (! $answer?->successful()) {
            $this->tell(false);

            return back()->withInput();
        }
        $item = MessageInbox::describe([$answer->json('item')])[0];
        $sender = $form['sender'] === 'team' ? null : User::findOrFail($form['sender']);
        $values = [
            'person' => mb_substr($item['name'], 0, 255),
            'email' => $form['to'] ?? null,
            'quote' => in_array($kind, ['contact', 'comment'], true) ? $item['message'] : null,
            'sender_id' => $sender?->id,
            'sender_name' => $sender->name ?? config('mail.from.name'),
            'writer_id' => $request->user()->id,
            'subject' => Str::squish($form['subject'] ?? ''),
            'body' => $form['body'] ?? '',
            'status' => $sendAt ? 'scheduled' : 'draft',
            'send_at' => $sendAt,
            'problem' => null,
        ];
        $new = $request->file('files') ?? [];

        if (empty($form['reply'])) {
            $this->checkFiles([], $new);
            $files = $this->store($new);
            try {
                $reply = Reply::create(['token' => $form['token'], 'kind' => $kind, 'message_id' => $id, 'files' => $files] + $values);
            } catch (UniqueConstraintViolationException) { // the button was pressed twice
                Storage::disk(Reply::DISK)->delete(array_column($files, 'path'));

                return redirect($this->messageAddress($request, $kind, $id));
            }
        } else {
            $reply = $this->change((int) $form['reply'], $kind, $id, $values, $form['keep'] ?? [], $new);
            if (! $reply) {
                ToastMagic::error(AdminLanguage::pick('এই উত্তরটি আর বদলানো যাবে না: এটি পাঠানো বা মুছে ফেলা হয়েছে', 'This reply can not change any more: it was sent or deleted'));

                return redirect($this->messageAddress($request, $kind, $id));
            }
        }

        $isDone = $form['action'] !== 'send' || $reply->send();
        $this->tell($isDone, [
            'draft' => ['ড্রাফট সেভ হয়েছে', 'Draft saved'],
            'send' => ['উত্তর পাঠানো হয়েছে', 'Reply sent'],
            'schedule' => ['শিডিউল করা হয়েছে', 'Scheduled'],
        ][$form['action']], ['পাঠানো যায়নি। কারণ নিচে দেখুন', 'It was not sent. The reason is below']);

        return redirect($this->messageAddress($request, $kind, $id, $form['action'] === 'draft' || ! $isDone ? $reply->id : null));
    }

    /* A planned answer that is deleted is not sent */
    public function destroyReply(Request $request, Reply $reply): RedirectResponse
    {
        // Not while it is being sent, and not the ones that were
        $isDone = DB::transaction(function () use ($reply) {
            $locked = Reply::lockForUpdate()->find($reply->id);

            return $locked?->isOpen() && $locked->delete();
        });
        $this->tell($isDone, ['মুছে ফেলা হয়েছে', 'Deleted'], ['এটি আগেই পাঠানো হয়েছে', 'It was sent already']);

        return redirect($this->messageAddress($request, $reply->kind, $reply->message_id));
    }

    public function file(Reply $reply, int $number): StreamedResponse
    {
        $file = $reply->files[$number] ?? abort(404);
        abort_unless(Storage::disk(Reply::DISK)->exists($file['path']), 404);

        return Storage::disk(Reply::DISK)->download($file['path'], $file['name'], ['Content-Type' => 'application/octet-stream']);
    }

    /* The row is locked, so it is not sent while it changes. null when it is too late */
    private function change(int $id, string $kind, string $message, array $values, array $keep, array $new): ?Reply
    {
        $gone = [];
        $reply = DB::transaction(function () use ($id, $kind, $message, $values, $keep, $new, &$gone) {
            $reply = Reply::to($kind, $message)->lockForUpdate()->find($id);
            if (! $reply?->isOpen()) {
                return null;
            }
            $kept = array_values(array_intersect_key($reply->files, array_flip($keep)));
            $this->checkFiles($kept, $new);
            $gone = array_diff(array_column($reply->files, 'path'), array_column($kept, 'path'));
            $reply->update(['files' => [...$kept, ...$this->store($new)]] + $values);

            return $reply;
        });
        Storage::disk(Reply::DISK)->delete($gone);

        return $reply;
    }

    /** @param UploadedFile[] $new */
    private function checkFiles(array $kept, array $new): void
    {
        $size = array_sum(array_column($kept, 'size')) + array_sum(array_map(fn ($file) => $file->getSize(), $new));
        if (count($kept) + count($new) > self::MOST_FILES || $size > self::MOST_MEGABYTES * 1024 * 1024) {
            throw ValidationException::withMessages(['files' => $this->problems()['files.max']]);
        }
    }

    /** @param UploadedFile[] $files */
    private function store(array $files): array
    {
        return array_map(fn (UploadedFile $file) => [
            'name' => mb_substr(preg_replace('/[\x00-\x1f\/\\\\"]+/u', ' ', $file->getClientOriginalName()) ?? 'file', -150),
            'size' => $file->getSize(),
            'path' => $file->store('site-replies', Reply::DISK) ?: throw new \RuntimeException('The file was not saved'),
        ], array_values($files));
    }

    /* The time is typed in the time of Bangladesh */
    private function readTime(string $time): Carbon
    {
        $time = Carbon::createFromFormat('Y-m-d\TH:i', $time, config('website.timezone'))->startOfMinute()->utc();
        if ($time->isPast() || $time->isAfter(now()->addYear())) {
            throw ValidationException::withMessages(['send_at' => $this->problems()['send_at.date_format']]);
        }

        return $time;
    }

    /* { admin: [User …], instructor: [User …] }: in whose name an answer can go */
    private function findPeople()
    {
        return User::where('role', 'admin')
            ->orWhere(fn ($query) => $query->where('role', 'instructor')->where('is_approved', true))
            ->orderBy('name')->get(['id', 'name', 'role'])->groupBy('role')->sortKeys();
    }

    private function countReplies(): array
    {
        $counts = Reply::whereIn('status', ['draft', 'failed', 'scheduled', 'sending'])
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return array_map(fn ($statuses) => $counts->only($statuses)->sum(), array_diff_key(self::STATUSES, ['sent' => 0]));
    }

    /* ['contact 64f…' => 'sent']: the most important one of its answers */
    private function findStates(array $items): array
    {
        $states = [];
        $replies = Reply::whereIn('message_id', array_column($items, 'id'))->get(['kind', 'message_id', 'status']);
        foreach (['sent', 'draft', 'sending', 'scheduled', 'failed'] as $status) { // the last one wins
            foreach ($replies->where('status', $status) as $reply) {
                $states["$reply->kind $reply->message_id"] = $status;
            }
        }

        return $states;
    }

    private function problems(): array
    {
        $pick = AdminLanguage::pick(...);
        $files = $pick('সর্বোচ্চ '.self::MOST_FILES.'টি ফাইল, সব মিলিয়ে '.self::MOST_MEGABYTES.' MB', 'At most '.self::MOST_FILES.' files, '.self::MOST_MEGABYTES.' MB together');
        $time = $pick('আগামী এক বছরের মধ্যে একটি সময় দিন', 'Choose a time in the next year');

        return [
            'to.*' => $pick('সঠিক ইমেইল ঠিকানা দিন', 'Write a correct email address'),
            'subject.*' => $pick('বিষয় লিখুন', 'Write a subject'),
            'body.required' => $pick('উত্তর লিখুন', 'Write the reply'),
            'body.max' => $pick('উত্তরটি অনেক বড়', 'The reply is too long'),
            'sender.*' => $pick('কে উত্তর দিচ্ছেন বেছে নিন', 'Choose who replies'),
            'send_at.required_if' => $time,
            'send_at.date_format' => $time,
            'files.max' => $files,
            'files.*.file' => $files,
            'files.*.uploaded' => $files,
            'files.*.extensions' => $pick('এই ধরনের ফাইল পাঠানো যায় না। যায়: ', 'This type of file can not be sent. Possible: ').implode(', ', self::FILE_TYPES),
        ];
    }

    private function tell(?bool $isDone, array $good = ['সেভ হয়েছে', 'Saved'], array $bad = ['ওয়েবসাইট সাড়া দিচ্ছে না', 'The website does not answer']): void
    {
        $isDone ? ToastMagic::success(AdminLanguage::pick(...$good)) : ToastMagic::error(AdminLanguage::pick(...$bad));
    }

    private function offline(): View
    {
        return view('site.website.offline', ['problem' => config('website.url') === '' || config('website.key') === '' ? 'settings' : 'connection']);
    }
}
