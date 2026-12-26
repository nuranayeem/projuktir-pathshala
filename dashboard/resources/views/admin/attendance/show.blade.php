@extends('layouts.admin')

@section('title', 'Session Attendance: ' . $liveClass->title)

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}">Attendance History</a></div>
        <div class="breadcrumb-item active">Session Sheet</div>
    </div>
@endsection

@section('main-content')
<div class="section-body">

    {{-- Session Overview Card --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <span class="badge badge-primary px-3 py-1 mb-2">{{ $liveClass->provider_label }}</span>
                    <h3 class="font-weight-bold text-dark mb-1">{{ $liveClass->title }}</h3>
                    <p class="text-muted small mb-0">
                        <strong>Course:</strong> {{ $liveClass->course?->title ?? 'N/A' }}
                        <span class="mx-2">•</span>
                        <strong>Instructor:</strong> {{ $liveClass->instructor?->name ?? 'N/A' }}
                        <span class="mx-2">•</span>
                        <strong>Scheduled:</strong> {{ $liveClass->scheduled_at ? $liveClass->scheduled_at->format('M d, Y · h:i A') : 'N/A' }}
                    </p>
                </div>
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.attendance.export-session', $liveClass->id) }}" class="btn btn-outline-primary mr-2" style="border-radius: 8px;">
                        <i class="fas fa-file-excel mr-1"></i> Export to Excel
                    </a>
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left mr-1"></i> Back to History
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendees Sheet Table --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 text-dark font-weight-bold" style="font-size: 1.15rem;">
                Enrolled Students Attendance ({{ method_exists($attendances, 'total') ? $attendances->total() : $attendances->count() }})
            </h4>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-md mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th>Student</th>
                            <th>Join Time</th>
                            <th>Platform</th>
                            <th>Status</th>
                            <th>Adjustment</th>
                            <th class="text-right">Change Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $record)
                            @php
                                $student = $record->student;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if(!empty($student?->profile_photo))
                                            <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="{{ $student->name }}" class="rounded-circle mr-3" style="width: 36px; height: 36px; object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-md mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; color: #475569;">
                                                {{ strtoupper(substr($student?->name ?? 'S', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-weight-bold text-dark">{{ $student?->name ?? 'Unknown Student' }}</div>
                                            <small class="text-muted">{{ $student?->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($record->joined_at)
                                        <span class="font-weight-bold text-dark">{{ $record->joined_at->format('h:i A') }}</span>
                                        <small class="text-muted d-block">{{ $record->joined_at->format('M d, Y') }}</small>
                                        @if($record->status === 'late' && $record->minutes_late)
                                            <span class="badge badge-light text-warning border px-2 py-0 mt-1 small" style="font-size: 10px;">
                                                +{{ $record->minutes_late }}m after start
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted small">Not Joined</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($record->source === 'app')
                                        <span class="badge badge-light border text-primary"><i class="fas fa-mobile-alt mr-1"></i> Mobile App</span>
                                    @elseif ($record->source === 'web')
                                        <span class="badge badge-light border text-info"><i class="fas fa-desktop mr-1"></i> Web Browser</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($record->status === 'present')
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Present</span>
                                    @elseif ($record->status === 'late')
                                        <span class="badge badge-warning px-2 py-1"><i class="fas fa-clock mr-1"></i> Late @if($record->minutes_late) ({{ $record->late_formatted ?: $record->minutes_late . 'm' }}) @endif</span>
                                    @else
                                        <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Absent</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($record->is_manually_adjusted)
                                        <span class="badge badge-secondary small" title="Updated by {{ $record->adjustedBy?->name ?? 'Staff' }}">
                                            <i class="fas fa-user-edit mr-1"></i> Adjusted
                                        </span>
                                    @else
                                        <span class="text-muted small">Automated</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <form action="{{ route('admin.attendance.update-status', [$liveClass->id, $student->id]) }}" method="POST" class="d-inline-flex align-items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-control form-control-sm mr-2" style="width: 110px; border-radius: 6px;" onchange="this.form.submit()">
                                            <option value="present" {{ $record->status === 'present' ? 'selected' : '' }}>Present</option>
                                            <option value="late" {{ $record->status === 'late' ? 'selected' : '' }}>Late</option>
                                            <option value="absent" {{ $record->status === 'absent' ? 'selected' : '' }}>Absent</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No students enrolled in this course yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    Showing {{ $attendances->firstItem() }} to {{ $attendances->lastItem() }} of {{ $attendances->total() }} students
                </span>
                <div>
                    {{ $attendances->links('vendor.pagination.stisla-default') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection

