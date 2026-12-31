{{-- Above the list of "Courses": app/Site/CourseGroups.php --}}
@use('App\Site\AdminLanguage')
<ul class="nav nav-pills mb-3" data-course-groups>
    @foreach ([null => ['সব', 'All']] + App\Site\CourseGroups::NAMES as $id => $name)
        <li class="nav-item">
            <a href="{{ route('admin.courses.index', $query + ($id ? ['group' => $id] : [])) }}"
                @class(['nav-link', 'active' => $id === (string) $chosen]) @if ($id === (string) $chosen) aria-current="page" @endif>
                {{ AdminLanguage::pick(...$name) }} ({{ $id ? $counts[$id] : array_sum($counts) }})
            </a>
        </li>
    @endforeach
</ul>
