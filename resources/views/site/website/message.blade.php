{{-- The right side of the messages: the chosen one, its answers and the form. messages.blade.php --}}
@use('App\Site\AdminLanguage')
@use('App\Site\MessageController')
@use('App\Site\MessageInbox')
@php
    $address = [$item['kind'], $item['id'], 'list' => $list];
    $phone = $item['phone'] ? "+88{$item['phone']}" : null;
    $isBangla = preg_match('/\p{Bengali}/u', $item['kind'] === 'comment' || $item['kind'] === 'contact' ? $item['message'] : '');
    $hasName = $item['name'] !== $item['email'];
    $size = fn (int $bytes) => $bytes < 1024 * 1024 ? max(1, round($bytes / 1024)).' KB' : round($bytes / 1024 / 1024, 1).' MB';
    $value = fn (string $field, $saved) => old($field, $saved);
    $start = $isBangla ? "প্রিয় {$item['name']},\n\n" : ($hasName ? "Hello {$item['name']},\n\n" : "Hello,\n\n");
@endphp

<article class="site-letter">
    <header>
        <div>
            <h2>{{ $item['subject'] }}</h2>
            <i class="site-order-status plain">{{ AdminLanguage::pick(...MessageInbox::KINDS[$item['kind']]) }}</i>
            <small>{{ MessageInbox::time($item['time']) }}</small>
        </div>
        <div class="site-letter-tools">
            <form method="POST" action="{{ route('admin.website.messages.unread', $address) }}">
                @csrf
                @method('PUT')
                <button class="site-button small icon" title="{{ AdminLanguage::pick('না পড়া হিসেবে রাখুন', 'Mark as unread') }}" aria-label="{{ AdminLanguage::pick('না পড়া হিসেবে রাখুন', 'Mark as unread') }}"><i class="fa-solid fa-envelope" aria-hidden="true"></i></button>
            </form>
            <form method="POST" action="{{ route('admin.website.messages.delete', $address) }}" data-ask="{{ $item['kind'] === 'comment'
                ? AdminLanguage::pick('কমেন্টটি ওয়েবসাইট থেকেও মুছে যাবে, সাথে এর সব উত্তর। মুছবেন?', 'The comment leaves the website too, with all replies to it. Delete it?')
                : AdminLanguage::pick('মেসেজটি ও এর সব উত্তর মুছে যাবে। মুছবেন?', 'The message and all replies to it will be gone. Delete it?') }}">
                @csrf
                @method('DELETE')
                <button class="site-button small icon danger" title="{{ AdminLanguage::pick('মুছুন', 'Delete') }}" aria-label="{{ AdminLanguage::pick('মুছুন', 'Delete') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </form>
        </div>
    </header>
    <p class="site-letter-who">
        @if ($hasName)
            <b>{{ $item['name'] }}</b>
        @endif
        @if ($item['email'])
            <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> {{ $item['email'] }}</span>
        @endif
        @if ($phone)
            <a href="tel:{{ $phone }}"><i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $item['phone'] }}</a>
            <a href="https://wa.me/{{ ltrim($phone, '+') }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
        @endif
        @if ($item['link'])
            <a href="{{ $item['link'] }}" target="_blank" rel="noopener">{{ AdminLanguage::pick('পোস্টটি দেখুন', 'See the post') }}</a>
        @endif
    </p>
    @if ($item['message'] !== '')
        <div class="site-letter-text">{{ $item['message'] }}</div>
    @endif
</article>

@foreach ($replies as $reply)
    @continue($reply->is($open))
    <article class="site-letter is-reply">
        <header>
            <div>
                <h2>{{ $reply->subject ?: AdminLanguage::pick('(বিষয় নেই)', '(no subject)') }}</h2>
                <i class="site-order-status {{ $reply->status }}">{{ AdminLanguage::pick(...MessageController::STATUS_NAMES[$reply->status]) }}</i>
                <small>{{ MessageInbox::time($reply->sent_at ?? $reply->send_at ?? $reply->updated_at) }} · {{ $reply->sender_name }}@if ($reply->email) → {{ $reply->email }}@endif</small>
            </div>
            @if ($reply->isOpen())
                <div class="site-letter-tools">
                    <a href="{{ route('admin.website.messages.show', [...$address, 'reply' => $reply->id]) }}" class="site-button small icon" title="{{ AdminLanguage::pick('বদলান', 'Edit') }}" aria-label="{{ AdminLanguage::pick('বদলান', 'Edit') }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                    <form method="POST" action="{{ route('admin.website.messages.reply.delete', [$reply, 'list' => $list]) }}" data-ask="{{ AdminLanguage::pick('এই উত্তরটি মুছবেন? এটি আর পাঠানো হবে না।', 'Delete this reply? It will not be sent.') }}">
                        @csrf
                        @method('DELETE')
                        <button class="site-button small icon danger" title="{{ AdminLanguage::pick('মুছুন', 'Delete') }}" aria-label="{{ AdminLanguage::pick('মুছুন', 'Delete') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                    </form>
                </div>
            @endif
        </header>
        @if ($reply->problem)
            <p class="site-warning">{{ $reply->problem }}</p>
        @endif
        <div class="site-letter-text">{{ $reply->body }}</div>
        @if ($reply->files)
            <p class="site-letter-files">
                @foreach ($reply->files as $number => $file)
                    <a href="{{ route('admin.website.messages.file', [$reply, $number]) }}" class="site-button small"><i class="fa-solid fa-paperclip" aria-hidden="true"></i> {{ $file['name'] }} ({{ $size($file['size']) }})</a>
                @endforeach
            </p>
        @endif
    </article>
@endforeach

<form method="POST" action="{{ route('admin.website.messages.reply', $address) }}" enctype="multipart/form-data" class="site-letter site-answer" data-answer
    data-most-files="{{ MessageController::MOST_FILES }}" data-most-size="{{ MessageController::MOST_MEGABYTES * 1024 * 1024 }}"
    data-too-much="{{ AdminLanguage::pick('সর্বোচ্চ '.MessageController::MOST_FILES.'টি ফাইল, সব মিলিয়ে '.MessageController::MOST_MEGABYTES.' MB', 'At most '.MessageController::MOST_FILES.' files, '.MessageController::MOST_MEGABYTES.' MB together') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="reply" value="{{ $open?->id }}">
    <header>
        <div>
            <h2>{{ $open ? AdminLanguage::pick('উত্তরটি বদলান', 'Change the reply') : AdminLanguage::pick('ইমেইলে উত্তর দিন', 'Reply by email') }}</h2>
            @if ($open)
                <i class="site-order-status {{ $open->status }}">{{ AdminLanguage::pick(...MessageController::STATUS_NAMES[$open->status]) }}</i>
                @if ($open->send_at)
                    <small>{{ MessageInbox::time($open->send_at) }}</small>
                @endif
            @endif
        </div>
        @if ($open)
            <div class="site-letter-tools">
                <a href="{{ route('admin.website.messages.show', $address) }}" class="site-button small icon" title="{{ AdminLanguage::pick('নতুন উত্তর', 'New reply') }}" aria-label="{{ AdminLanguage::pick('নতুন উত্তর', 'New reply') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i></a>
                <button form="delete-reply" class="site-button small icon danger" title="{{ AdminLanguage::pick('মুছুন', 'Delete') }}" aria-label="{{ AdminLanguage::pick('মুছুন', 'Delete') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </div>
        @endif
    </header>
    @if ($open?->problem)
        <p class="site-warning">{{ AdminLanguage::pick('পাঠানো যায়নি', 'Not sent') }}: {{ $open->problem }}</p>
    @endif
    @if ($errors->any())
        <div class="site-warning" role="alert">
            @foreach (array_unique($errors->all()) as $problem)
                <div>{{ $problem }}</div>
            @endforeach
        </div>
    @endif
    @if (! $item['email'])
        <p class="site-warning calm">{{ AdminLanguage::pick('এই মানুষটি ইমেইল দেননি। কল বা হোয়াটসঅ্যাপ করুন, অথবা ইমেইল জানা থাকলে নিচে লিখুন।', 'This person gave no email address. Call or use WhatsApp, or write the address below if you know it.') }}</p>
    @endif

    <div class="site-answer-fields">
        <label>
            <span>{{ AdminLanguage::pick('কে উত্তর দিচ্ছেন', 'Reply as') }}</span>
            @php($sender = $value('sender', $open ? ($open->sender_id ?? 'team') : auth()->id()))
            <select name="sender" class="form-control">
                <option value="team" @selected((string) $sender === 'team')>{{ config('mail.from.name') }} ({{ AdminLanguage::pick('টিম', 'team') }})</option>
                @foreach ($people as $role => $group)
                    <optgroup label="{{ $role === 'admin' ? AdminLanguage::pick('অ্যাডমিন', 'Admins') : AdminLanguage::pick('ইন্সট্রাক্টর', 'Instructors') }}">
                        @foreach ($group as $person)
                            <option value="{{ $person->id }}" @selected((string) $sender === (string) $person->id)>{{ $person->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </label>
        <label>
            <span>{{ AdminLanguage::pick('যাকে পাঠাবেন', 'To') }}</span>
            <input type="email" name="to" value="{{ $value('to', $open ? $open->email : $item['email']) }}" maxlength="255" required class="form-control">
        </label>
        <label class="wide">
            <span>{{ AdminLanguage::pick('বিষয়', 'Subject') }}</span>
            <input type="text" name="subject" value="{{ $value('subject', $open ? $open->subject : ($item['kind'] === 'newsletter' ? '' : mb_substr("Re: {$item['subject']}", 0, 200))) }}" maxlength="200" required class="form-control">
        </label>
        <label class="wide">
            <span>{{ AdminLanguage::pick('উত্তর', 'Reply') }}</span>
            <textarea name="body" rows="9" maxlength="20000" required class="form-control site-long">{{ $value('body', $open ? $open->body : $start) }}</textarea>
            <small>{{ AdminLanguage::pick('নিচে নাম লিখতে হবে না: যিনি উত্তর দিচ্ছেন তার নাম আর মূল মেসেজ নিজে থেকেই যুক্ত হবে।', 'No need to sign it: the name of who replies and the original message are added by themselves.') }}</small>
        </label>
        <div class="wide">
            <span>{{ AdminLanguage::pick('ফাইল', 'Files') }}</span>
            @foreach ($open->files ?? [] as $number => $file)
                <label class="site-answer-file">
                    <input type="checkbox" name="keep[]" value="{{ $number }}" data-size="{{ $file['size'] }}" @checked(! $errors->any() || in_array($number, old('keep', [])))>
                    {{ $file['name'] }} ({{ $size($file['size']) }})
                    <a href="{{ route('admin.website.messages.file', [$open, $number]) }}">{{ AdminLanguage::pick('নামান', 'Download') }}</a>
                </label>
            @endforeach
            <input type="file" name="files[]" multiple accept=".{{ implode(',.', MessageController::FILE_TYPES) }}" class="form-control" aria-label="{{ AdminLanguage::pick('ফাইল যোগ করুন', 'Add files') }}">
            <small>{{ AdminLanguage::pick('সর্বোচ্চ '.MessageController::MOST_FILES.'টি, সব মিলিয়ে '.MessageController::MOST_MEGABYTES.' MB: ', 'At most '.MessageController::MOST_FILES.', '.MessageController::MOST_MEGABYTES.' MB together: ') }}{{ implode(', ', MessageController::FILE_TYPES) }}</small>
            <small class="site-answer-problem" data-file-problem role="alert"></small>
        </div>
    </div>

    {{-- "Save draft" is the first one: the key Enter in a field uses the first button, and must not send --}}
    <footer>
        <button name="action" value="draft" class="site-button" formnovalidate>{{ AdminLanguage::pick('ড্রাফট সেভ করুন', 'Save draft') }}</button>
        <span class="site-answer-later">
            <input type="datetime-local" name="send_at" value="{{ $value('send_at', $open?->send_at?->timezone(config('website.timezone'))->format('Y-m-d\TH:i')) }}"
                min="{{ now(config('website.timezone'))->format('Y-m-d\TH:i') }}" class="form-control" aria-label="{{ AdminLanguage::pick('কখন পাঠাবেন (বাংলাদেশ সময়)', 'When to send it (time in Bangladesh)') }}">
            <button name="action" value="schedule" class="site-button">{{ AdminLanguage::pick('শিডিউল করুন', 'Schedule') }}</button>
        </span>
        <button name="action" value="send" class="site-button main">{{ AdminLanguage::pick('এখনই পাঠান', 'Send now') }}</button>
    </footer>
</form>
@if ($open)
    <form id="delete-reply" method="POST" action="{{ route('admin.website.messages.reply.delete', [$open, 'list' => $list]) }}" data-ask="{{ AdminLanguage::pick('এই উত্তরটি মুছবেন? এটি আর পাঠানো হবে না।', 'Delete this reply? It will not be sent.') }}">
        @csrf
        @method('DELETE')
    </form>
@endif
