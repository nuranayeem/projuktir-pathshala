@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="eduex-greeting-title mb-0" style="font-size: 22px;">My Course Bundles</h3>
                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 11px;">
                    {{ count($bundles) }} Bundles
                </span>
            </div>
            <p class="text-muted mb-0 small">Group multiple courses together into attractive discount packages.</p>
        </div>
        <div>
            <a href="{{ route('instructor.bundles.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                <i class="hgi-stroke hgi-plus-sign"></i> <span>Create New Bundle</span>
            </a>
        </div>
    </div>

    <!-- Bundles Table / Card List -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr>
                        <th class="py-3 px-3 text-secondary small fw-bold">Bundle Package</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">Price</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">Included Courses</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">Status</th>
                        <th class="py-3 px-3 text-secondary small fw-bold">Approval</th>
                        <th class="py-3 px-3 text-secondary small fw-bold text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bundles as $bundle)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($bundle->featured_image)
                                        <img src="{{ asset('storage/' . $bundle->featured_image) }}"
                                            alt="{{ $bundle->title }}" class="rounded-3 shadow-sm"
                                            style="width: 52px; height: 52px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
                                            style="width: 52px; height: 52px; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); font-size: 20px;">
                                            <i class="hgi-stroke hgi-folder-02"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">{{ Str::limit($bundle->title, 50) }}</h6>
                                        <span class="text-muted small" style="font-size: 11.5px;">Created {{ $bundle->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="fw-bold text-dark" style="font-size: 15px;">{{ currency_format($bundle->price) }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge rounded-pill bg-info-subtle text-info px-2 py-1 fw-bold" style="font-size: 11px;">
                                    <i class="hgi-stroke hgi-book-open-01 me-1"></i> {{ $bundle->courses->count() }} Courses
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                @if($bundle->status === 'active')
                                    <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-bold" style="font-size: 11px;">Active</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1 fw-bold" style="font-size: 11px;">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                @if($bundle->approval_status === 'approved')
                                    <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-bold" style="font-size: 11px;">Approved</span>
                                @elseif($bundle->approval_status === 'rejected')
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-2 py-1 fw-bold" style="font-size: 11px;">Rejected</span>
                                @else
                                    <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1 fw-bold" style="font-size: 11px;">Pending</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('instructor.bundles.edit', $bundle->id) }}"
                                        class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-semibold text-primary" title="Edit">
                                        <i class="hgi-stroke hgi-pencil-edit-02 me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('instructor.bundles.destroy', $bundle->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this bundle?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-circle text-danger p-2" title="Delete">
                                            <i class="hgi-stroke hgi-delete-02"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-icon-circle mb-3 mx-auto" style="width: 56px; height: 56px; border-radius: 50%; background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                    <i class="hgi-stroke hgi-folder-02"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">No course bundles found</h6>
                                <p class="text-muted small mb-3">Group your courses together to offer package discounts and boost enrollments.</p>
                                <a href="{{ route('instructor.bundles.create') }}" class="eduex-filter-btn" style="border-radius: 30px;">
                                    <i class="hgi-stroke hgi-plus-sign"></i> <span>Create Your First Bundle</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($bundles, 'links') && $bundles->hasPages())
            <div class="mt-4 pt-3 border-top">
                {{ $bundles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
