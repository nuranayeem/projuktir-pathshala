{{-- "Edit website" in the menu of the admin area: app/Site/AddMenuItem.php --}}
<li class="{{ request()->routeIs('admin.website.*') ? 'active' : '' }}">
    <a href="{{ route('admin.website.index') }}" class="nav-link">
        <i class="fas fa-edit"></i><span>{{ \App\Site\AdminLanguage::pick('ওয়েবসাইট এডিট', 'Edit website') }}</span>
    </a>
</li>
