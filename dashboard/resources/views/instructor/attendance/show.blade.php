@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    {{-- Header Area --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill px-2 py-1 small fw-bold" style="background: var(--eduex-primary-light, #f3f0ff); color: var(--eduex-primary, #635bff);">
                    {{ $liveClass->provider_label }}
                </span>
                <h3 class="eduex-greeting-title mb-0" style="font-size: 22px;">{{ $liveClass->title }}</h3>
            </div>
            <p class="text-muted mb-0 small">
                <strong>Course:</strong> {{ $liveClass->course?->title ?? 'N/A' }}
                <span class="mx-2">•</span>
                <strong>Scheduled:</strong> {{ $liveClass->scheduled_at ? $liveClass->scheduled_at->format('M d, Y · h:i A') : 'N/A' }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('instructor.attendance.export-session', $liveClass->id) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 small fw-bold">
                <i class="hgi-stroke hgi-download-04 me-1"></i> Export to Excel / CSV
            </a>
            <a href="{{ route('instructor.attendance.index') }}" class="btn btn-light rounded-pill px-3 py-2 small fw-bold">
                <i class="hgi-stroke hgi-arrow-left-01 me-1"></i> Back to History
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" style="background: #f0fdf4; color: #15803d;">
            <i class="hgi-stroke hgi-checkmark-circle-01 me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Attendees Sheet --}}
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0">Enrolled Students Attendance ({{ method_exists($attendances, 'total') ? $attendances->total() : $attendances->count() }})</h5>
            @if(empty($settings['attendance_instructor_can_edit']))
                <span class="badge bg-light text-muted border small">Status locked by Administrator</span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                    <tr class="text-muted small text-uppercase fw-bold">
                        <th>Student</th>
                        <th>Join Time</th>
                        <th>Device / Platform</th>
                        <th>Status</th>
                        <th>Manual Adjustment</th>
                        @if(!empty($settings['attendance_instructor_can_edit']))
                            <th class="text-end">Update Status</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $record)
                        @php $student = $record->student; @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if(!empty($student?->profile_photo))
                                        <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="{{ $student->name }}" class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-secondary" style="width: 36px; height: 36px; background: #f1f5f9; font-size: 14px;">
                                            {{ strtoupper(substr($student?->name ?? 'S', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $student?->name ?? 'Student' }}</div>
                                        <div class="text-muted small" style="font-size: 11px;">{{ $student?->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($record->joined_at)
                                    <span class="fw-bold text-dark d-block">{{ $record->joined_at->format('h:i A') }}</span>
                                    <span class="text-muted small" style="font-size: 11px;">{{ $record->joined_at->format('M d, Y') }}</span>
                                    @if($record->status === 'late' && $record->minutes_late)
                                        <span class="badge rounded-pill bg-light text-warning border px-2 py-0 mt-1 small" style="font-size: 10.5px;">
                                            +{{ $record->minutes_late }}m after start
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted small">Not Joined</span>
                                @endif
                            </td>
                            <td>
                                @if ($record->source === 'app')
                                    <span class="badge rounded-pill bg-light text-primary border px-2 py-1 small">
                                        <i class="hgi-stroke hgi-smart-phone-01 me-1"></i> Mobile App
                                    </span>
                                @elseif ($record->source === 'web')
                                    <span class="badge rounded-pill bg-light text-info border px-2 py-1 small">
                                        <i class="hgi-stroke hgi-laptop me-1"></i> Web Browser
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($record->status === 'present')
                                    <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: #dcfce7; color: #16a34a;">
                                        <i class="hgi-stroke hgi-checkmark-circle-01 me-1"></i> Present
                                    </span>
                                @elseif ($record->status === 'late')
                                    <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: #ffedd5; color: #ea580c;">
                                        <i class="hgi-stroke hgi-time-02 me-1"></i> Late
                                        @if($record->minutes_late)
                                            ({{ $record->late_formatted ?: $record->minutes_late . 'm' }})
                                        @endif
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1 fw-bold" style="background: #fee2e2; color: #dc2626;">
                                        <i class="hgi-stroke hgi-cancel-01 me-1"></i> Absent
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($record->is_manually_adjusted)
                                    <span class="badge rounded-pill bg-light text-secondary border px-2 py-1 small" title="Updated by {{ $record->adjustedBy?->name ?? 'Instructor' }}">
                                        Adjusted
                                    </span>
                                @else
                                    <span class="text-muted small">Automatic</span>
                                @endif
                            </td>
                            @if(!empty($settings['attendance_instructor_can_edit']))
                                <td class="text-end">
                                    <form action="{{ route('instructor.attendance.update-status', [$liveClass->id, $student->id]) }}" method="POST" class="d-inline-flex align-items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm rounded-3" style="width: 105px;" onchange="this.form.submit()">
                                            <option value="present" {{ $record->status === 'present' ? 'selected' : '' }}>Present</option>
                                            <option value="late" {{ $record->status === 'late' ? 'selected' : '' }}>Late</option>
                                            <option value="absent" {{ $record->status === 'absent' ? 'selected' : '' }}>Absent</option>
                                        </select>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No students currently enrolled in this course.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <span class="text-muted small">
                    Showing {{ $attendances->firstItem() }} to {{ $attendances->lastItem() }} of {{ $attendances->total() }} students
                </span>
                <div>
                    {{ $attendances->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

