{{-- "Edit website", "Orders", "Batches", "Seminars" and "Messages" in the menu of the admin area: app/Site/AddMenuItem.php --}}
@php($isSeminars = request()->routeIs('admin.website.items*') && request()->route('list') === 'seminars')
<li class="{{ request()->routeIs('admin.website.*') && ! $isSeminars && ! request()->routeIs('admin.website.orders', 'admin.website.batches*', 'admin.website.messages*') ? 'active' : '' }}">
    <a href="{{ route('admin.website.index') }}" class="nav-link">
        <i class="fas fa-edit"></i><span>{{ \App\Site\AdminLanguage::pick('ওয়েবসাইট এডিট', 'Edit website') }}</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin.website.orders') ? 'active' : '' }}">
    <a href="{{ route('admin.website.orders') }}" class="nav-link">
        <i class="fas fa-receipt"></i><span>{{ \App\Site\AdminLanguage::pick('অর্ডার', 'Orders') }}</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin.website.batches*') ? 'active' : '' }}">
    <a href="{{ route('admin.website.batches') }}" class="nav-link">
        <i class="fas fa-users"></i><span>{{ \App\Site\AdminLanguage::pick('ব্যাচ', 'Batches') }}</span>
    </a>
</li>
<li class="{{ $isSeminars ? 'active' : '' }}">
    <a href="{{ route('admin.website.items', 'seminars') }}" class="nav-link">
        <i class="fas fa-chalkboard-teacher"></i><span>{{ \App\Site\AdminLanguage::pick('সেমিনার', 'Seminars') }}</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin.website.messages*') ? 'active' : '' }}">
    <a href="{{ route('admin.website.messages') }}" class="nav-link">
        <i class="fas fa-envelope"></i><span>{{ \App\Site\AdminLanguage::pick('মেসেজ', 'Messages') }}
            @if ($unread = \App\Site\MessageInbox::countUnread())
                <b data-unread="{{ $unread }}" style="margin-left:6px;padding:1px 8px;border-radius:10px;background:#c9252d;color:#fff;font-size:11px;font-weight:600;line-height:1.6;">{{ $unread > 99 ? '99+' : $unread }}</b>
            @endif
        </span>
    </a>
</li>
