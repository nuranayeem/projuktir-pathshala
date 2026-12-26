@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="eduex-greeting-title mb-0">Course Discussions</h2>
                <span class="eduex-badge-count-pill">{{ $discussions->total() }}</span>
            </div>
            <p class="eduex-greeting-subtitle mb-0">Interact with your students, answer questions, and post announcements for your courses.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="eduex-filter-btn d-flex align-items-center gap-2 px-3 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#newAnnouncementCollapse" aria-expanded="false" aria-controls="newAnnouncementCollapse" style="border-radius: 30px; font-weight: 600;">
                <i class="hgi-stroke hgi-megaphone-01"></i> <span>Post Announcement</span>
            </button>
        </div>
    </div>

    <!-- Post Announcement Collapse Form -->
    <div class="collapse mb-4" id="newAnnouncementCollapse">
        <div class="eduex-modern-table-card p-4" style="border: 1px solid rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.2); box-shadow: 0 4px 20px rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.06);">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 38px; height: 38px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 18px;">
                        <i class="hgi-stroke hgi-megaphone-01"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 16px;">Create a Forum Thread / Announcement</h5>
                        <p class="text-muted small mb-0">Broadcast messages or start a discussion thread in your courses.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#newAnnouncementCollapse"></button>
            </div>
            
            <form id="new-announcement-form" method="POST" action="">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="announcement-course-id" class="form-label fw-semibold small text-muted">Select Course <span class="text-danger">*</span></label>
                        <select class="form-select" id="announcement-course-id" required style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                            <option value="" disabled selected>-- Select Course --</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="announcement-title" class="form-label fw-semibold small text-muted">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="announcement-title" name="title" required placeholder="Enter announcement or thread title" style="border-radius: 12px; height: 46px; font-size: 13.5px; border-color: #e2e8f0;">
                    </div>
                    <div class="col-12">
                        <label for="announcement-content" class="form-label fw-semibold small text-muted">Content / Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="announcement-content" name="content" rows="4" required placeholder="Write the announcement description or discussion details..." style="border-radius: 12px; font-size: 13.5px; border-color: #e2e8f0;"></textarea>
                    </div>
                    <div class="col-12 d-flex gap-4 flex-wrap">
                        <div class="form-check form-switch d-flex align-items-center gap-2">
                            <input class="form-check-input" type="checkbox" name="is_announcement" id="check_is_announcement" value="1" checked style="cursor: pointer;">
                            <label class="form-check-label small fw-semibold text-dark" for="check_is_announcement" style="cursor: pointer;">Flag as Announcement</label>
                        </div>
                        <div class="form-check form-switch d-flex align-items-center gap-2">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="check_is_pinned" value="1" style="cursor: pointer;">
                            <label class="form-check-label small fw-semibold text-dark" for="check_is_pinned" style="cursor: pointer;">Pin to Top</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2 justify-content-end pt-2 border-top">
                        <button type="button" class="eduex-reset-btn" data-bs-toggle="collapse" data-bs-target="#newAnnouncementCollapse" style="border-radius: 30px;">Cancel</button>
                        <button type="submit" class="eduex-filter-btn px-4 py-2" style="border-radius: 30px; font-weight: 600;">
                            <i class="hgi-stroke hgi-sent me-1"></i> Post Thread
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="eduex-assignment-filter-card mb-4 p-3">
        <form method="GET" action="{{ route('instructor.discussions.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <select class="form-select" name="course_id" onchange="this.form.submit()" style="border-radius: 10px; height: 42px; font-size: 13.5px; border-color: #e2e8f0;">
                        <option value="">All Courses Discussions</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" {{ $selectedCourseId == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="hgi-stroke hgi-search-01"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" name="search" value="{{ $search }}" placeholder="Search discussions..." style="border-radius: 0 10px 10px 0; height: 42px; font-size: 13.5px; border-color: #e2e8f0;">
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('instructor.discussions.index') }}" class="eduex-reset-btn w-100 justify-content-center" style="height: 42px;">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Discussions Table / List -->
    <div class="eduex-modern-table-card mb-4">
        <div class="table-responsive">
            <table class="table align-middle eduex-modern-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Discussion Info</th>
                        <th>Course</th>
                        <th>Replies</th>
                        <th>Likes</th>
                        <th>Badges</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($discussions as $d)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0">
                                        @if($d->user->profile_photo)
                                            <img src="{{ asset('storage/' . $d->user->profile_photo) }}" alt="{{ $d->user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 1.5px solid #e2e8f0;">
                                        @else
                                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; background: linear-gradient(135deg, #635bff 0%, #818cf8 100%); font-size: 14px;">
                                                {{ strtoupper(substr($d->user->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="mb-1 fw-bold text-truncate" style="max-width: 320px; font-size: 14.5px;">
                                            <a href="{{ route('instructor.discussions.show', $d->id) }}" class="text-dark text-decoration-none hover-primary">{{ $d->title }}</a>
                                        </h6>
                                        <div class="text-muted small d-flex align-items-center gap-1" style="font-size: 12px;">
                                            <span>By <strong class="text-secondary">{{ $d->user->name }}</strong></span>
                                            <span>•</span>
                                            <span>{{ $d->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1 text-secondary" style="font-size: 13px; font-weight: 500;">
                                    <i class="hgi-stroke hgi-book-open-01 text-primary" style="font-size: 14px;"></i>
                                    <span class="text-truncate" style="max-width: 200px;">{{ $d->course->title }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border px-3 py-1 font-monospace" style="font-size: 12px;">{{ $d->replies_count }}</span>
                            </td>
                            <td>
                                <span class="d-inline-flex align-items-center gap-1 text-muted small fw-semibold" style="font-size: 12.5px;">
                                    <i class="hgi-stroke hgi-thumbs-up text-secondary"></i> {{ $d->likes_count }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap align-items-center">
                                    @if ($d->is_pinned)
                                        <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 small d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                            <i class="hgi-stroke hgi-pin" style="font-size: 11px;"></i> Pinned
                                        </span>
                                    @endif
                                    @if ($d->is_announcement)
                                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 small d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                                            <i class="hgi-stroke hgi-megaphone-01" style="font-size: 11px;"></i> Announcement
                                        </span>
                                    @endif
                                    @if (!$d->is_pinned && !$d->is_announcement)
                                        <span class="text-muted small" style="font-size: 11.5px;">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2 align-items-center">
                                    <a href="{{ route('instructor.discussions.show', $d->id) }}" class="btn btn-sm btn-outline-primary px-3 d-inline-flex align-items-center gap-1" style="border-radius: 8px; font-weight: 600; font-size: 12.5px; height: 32px;">
                                        <span>View</span>
                                    </a>
                                    
                                    <form method="POST" action="{{ route('instructor.discussions.destroy', $d->id) }}" onsubmit="return confirm('Delete this thread and all replies permanently?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 32px; height: 32px; padding: 0;" title="Delete Thread">
                                            <i class="hgi-stroke hgi-delete-02" style="font-size: 14px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: rgba(var(--eduex-primary-rgb, 99, 91, 255), 0.08); color: var(--eduex-primary, #635bff); font-size: 28px;">
                                        <i class="hgi hgi-stroke hgi-rounded hgi-conversation"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">No Discussion Threads Found</h6>
                                    <p class="text-muted small mb-0">No discussion threads found for your courses matching the criteria.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($discussions->hasPages())
            <!-- Pagination -->
            <div class="d-flex justify-content-center py-3 border-top">
                {!! $discussions->appends(['course_id' => $selectedCourseId, 'search' => $search])->links('pagination::bootstrap-4') !!}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const courseSelect = document.getElementById('announcement-course-id');
    const form = document.getElementById('new-announcement-form');
    
    function updateFormAction() {
        if (!courseSelect || !form) return;
        const val = courseSelect.value;
        if (val) {
            form.action = "{{ route('instructor.discussions.store', ['courseId' => ':courseId']) }}".replace(':courseId', val);
        } else {
            form.action = "";
        }
    }

    if (courseSelect) {
        courseSelect.addEventListener('change', updateFormAction);
        updateFormAction();
    }
</script>
@endpush
