{{-- In the menu under "Pending Instructors": app/Site/AddTeacherForm.php --}}
<li class="{{ request()->routeIs('admin.instructor-form.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.instructor-form.edit') }}">{{ \App\Site\AdminLanguage::pick('আবেদন ফর্ম', 'Application Form') }}</a>
</li>
