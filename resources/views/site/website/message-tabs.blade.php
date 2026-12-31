{{-- Inbox, drafts, planned and sent: the first line of every page of the messages --}}
@use('App\Site\AdminLanguage')
<nav class="site-tabs" aria-label="{{ AdminLanguage::pick('মেসেজ', 'Messages') }}">
    @foreach (App\Site\MessageController::FOLDERS as $id => $name)
        <a href="{{ $id === 'inbox' ? route('admin.website.messages') : route('admin.website.messages.folder', $id) }}"
            @if ($id === $folder) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }}@if ($counts[$id] ?? 0) <small>{{ $counts[$id] }}</small>@endif</a>
    @endforeach
</nav>
