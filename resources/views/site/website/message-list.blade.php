{{-- The left side of the messages: what visitors sent, or in the other folders the answers --}}
@use('App\Site\AdminLanguage')
@use('App\Site\MessageController')
@use('App\Site\MessageInbox')
@if ($folder === 'inbox')
    @forelse ($items as $one)
        @php($state = $states["{$one['kind']} {$one['id']}"] ?? null)
        @php($isOpen = $item && $item['id'] === $one['id'] && $item['kind'] === $one['kind'])
        <a href="{{ route('admin.website.messages.show', [$one['kind'], $one['id'], 'list' => $list]) }}" class="site-mail {{ $one['isRead'] ? '' : 'is-new' }} {{ $isOpen ? 'is-open' : '' }}" @if ($isOpen) aria-current="true" @endif>
            <span class="site-mail-top">
                <b>{{ $one['name'] }}</b>
                <small>{{ MessageInbox::time($one['time'], 'M j, g:i A') }}</small>
            </span>
            <span class="site-mail-subject">{{ $one['subject'] }}</span>
            <small>{{ Str::limit(Str::squish($one['message']), 90) }}</small>
            <span class="site-mail-end">
                <i class="site-order-status plain">{{ AdminLanguage::pick(...MessageInbox::KINDS[$one['kind']]) }}</i>
                @if (! $one['isRead'])
                    <i class="site-order-status new">{{ AdminLanguage::pick('নতুন', 'New') }}</i>
                @endif
                @if ($state)
                    <i class="site-order-status {{ $state }}">{{ $state === 'sent' ? AdminLanguage::pick('উত্তর দেওয়া', 'Replied') : AdminLanguage::pick(...MessageController::STATUS_NAMES[$state]) }}</i>
                @endif
            </span>
        </a>
    @empty
        <p class="site-nothing">{{ $choice === [] ? AdminLanguage::pick('এখনো কোনো মেসেজ আসেনি।', 'No messages yet.') : AdminLanguage::pick('কোনো মেসেজ পাওয়া যায়নি।', 'No message was found.') }}</p>
    @endforelse
@else
    @forelse ($found as $one)
        @php($isOpen = $chosenReply === $one->id)
        <a href="{{ route('admin.website.messages.show', [$one->kind, $one->message_id, 'list' => $list, 'reply' => $one->id]) }}" class="site-mail {{ $isOpen ? 'is-open' : '' }}" @if ($isOpen) aria-current="true" @endif>
            <span class="site-mail-top">
                <b>{{ $one->person }}</b>
                <small>{{ MessageInbox::time($one->sent_at ?? $one->send_at ?? $one->updated_at, 'M j, g:i A') }}</small>
            </span>
            <span class="site-mail-subject">{{ $one->subject ?: AdminLanguage::pick('(বিষয় নেই)', '(no subject)') }}</span>
            <small>{{ Str::limit(Str::squish($one->body), 90) }}</small>
            <span class="site-mail-end">
                <i class="site-order-status plain">{{ $one->sender_name }}</i>
                <i class="site-order-status {{ $one->status }}">{{ AdminLanguage::pick(...MessageController::STATUS_NAMES[$one->status]) }}</i>
                @if ($one->files)
                    <i class="fa-solid fa-paperclip" title="{{ count($one->files) }}"></i>
                @endif
            </span>
        </a>
    @empty
        <p class="site-nothing">{{ AdminLanguage::pick('এখানে কিছু নেই।', 'Nothing here.') }}</p>
    @endforelse
@endif

@if ($folder === 'inbox' && $items !== [])
    <p class="site-order-count">
        @php($last = $first + count($items) - 1)
        {{ AdminLanguage::pick("মোট {$total}টির মধ্যে {$first}–{$last}", "Showing {$first}–{$last} of {$total}") }}
    </p>
@endif
@if ($pages > 1)
    <nav class="site-tabs" aria-label="{{ AdminLanguage::pick('পেজ', 'Pages') }}">
        @foreach ($numbers as $number)
            @if ($number === null)
                <span>…</span>
            @else
                <a href="{{ $folder === 'inbox' ? route('admin.website.messages', [...$choice, 'page' => $number]) : route('admin.website.messages.folder', [$folder, 'page' => $number]) }}" @if ($number === $page) class="active" aria-current="page" @endif>{{ $number }}</a>
            @endif
        @endforeach
    </nav>
@endif
