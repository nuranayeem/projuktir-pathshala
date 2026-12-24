@extends('layouts.admin')

@section('title', 'Attendance History')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item active">Attendance History</div>
    </div>
@endsection

@section('main-content')
<div class="section-body">

    {{-- ─── 4 Top KPI Stat Cards (Matching Image 2) ─────────────────────────── --}}
    <div class="row mb-4">
        {{-- Card 1: Total Attendance --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="card card-statistic-1 shadow-sm border-0" style="border-radius: 12px; height: 100%;">
                <div class="card-icon" style="background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%); border-radius: 12px; margin: 15px; width: 60px; height: 60px; line-height: 60px; text-align: center;">
                    <i class="fas fa-users text-white" style="font-size: 24px; vertical-align: middle;"></i>
                </div>
                <div class="card-wrap p-3">
                    <div class="card-header p-0">
                        <h4 class="text-muted small text-uppercase font-weight-bold">Total Attendance</h4>
                    </div>
                    <div class="card-body p-0 mt-1">
                        <span class="font-weight-bold text-dark" style="font-size: 28px;">{{ number_format($statistics['total_attendance']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Present Records --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="card card-statistic-1 shadow-sm border-0" style="border-radius: 12px; height: 100%;">
                <div class="card-icon" style="background: linear-gradient(135deg, #4ade80 0%, #16a34a 100%); border-radius: 12px; margin: 15px; width: 60px; height: 60px; line-height: 60px; text-align: center;">
                    <i class="fas fa-check-circle text-white" style="font-size: 24px; vertical-align: middle;"></i>
                </div>
                <div class="card-wrap p-3">
                    <div class="card-header p-0">
                        <h4 class="text-muted small text-uppercase font-weight-bold">Present Records</h4>
                    </div>
                    <div class="card-body p-0 mt-1">
                        <span class="font-weight-bold text-success" style="font-size: 28px;">{{ number_format($statistics['present_count']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Late Records --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="card card-statistic-1 shadow-sm border-0" style="border-radius: 12px; height: 100%;">
                <div class="card-icon" style="background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%); border-radius: 12px; margin: 15px; width: 60px; height: 60px; line-height: 60px; text-align: center;">
                    <i class="fas fa-clock text-white" style="font-size: 24px; vertical-align: middle;"></i>
                </div>
                <div class="card-wrap p-3">
                    <div class="card-header p-0">
                        <h4 class="text-muted small text-uppercase font-weight-bold">Late Records</h4>
                    </div>
                    <div class="card-body p-0 mt-1">
                        <span class="font-weight-bold text-warning" style="font-size: 28px;">{{ number_format($statistics['late_count']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 4: Absent Records --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="card card-statistic-1 shadow-sm border-0" style="border-radius: 12px; height: 100%;">
                <div class="card-icon" style="background: linear-gradient(135deg, #64748b 0%, #334155 100%); border-radius: 12px; margin: 15px; width: 60px; height: 60px; line-height: 60px; text-align: center;">
                    <i class="fas fa-user-times text-white" style="font-size: 24px; vertical-align: middle;"></i>
                </div>
                <div class="card-wrap p-3">
                    <div class="card-header p-0">
                        <h4 class="text-muted small text-uppercase font-weight-bold">Absent Records</h4>
                    </div>
                    <div class="card-body p-0 mt-1">
                        <span class="font-weight-bold text-secondary" style="font-size: 28px;">{{ number_format($statistics['absent_count']) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Filter Form (Matching Image 2) ──────────────────────────────────── --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.attendance.index') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="dd / mm / yyyy" style="border-radius: 8px;">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="dd / mm / yyyy" style="border-radius: 8px;">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">Course</label>
                        <select name="course_id" class="form-control select2" style="border-radius: 8px;">
                            <option value="">Search classes</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                                    {{ Str::limit($c->title, 40) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">Instructor</label>
                        <select name="instructor_id" class="form-control select2" style="border-radius: 8px;">
                            <option value="">Select Instructor</option>
                            @foreach ($instructors as $inst)
                                <option value="{{ $inst->id }}" {{ request('instructor_id') == $inst->id ? 'selected' : '' }}>
                                    {{ $inst->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">Source / Provider</label>
                        <select name="source" class="form-control" style="border-radius: 8px;">
                            <option value="all" {{ request('source', 'all') === 'all' ? 'selected' : '' }}>All</option>
                            <option value="google_meet" {{ request('source') === 'google_meet' ? 'selected' : '' }}>Google Meet</option>
                            <option value="zoom" {{ request('source') === 'zoom' ? 'selected' : '' }}>Zoom</option>
                            <option value="custom" {{ request('source') === 'custom' ? 'selected' : '' }}>Custom Link</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="font-weight-bold small text-muted">Status</label>
                        <select name="status_filter" class="form-control" style="border-radius: 8px;">
                            <option value="all" {{ request('status_filter', 'all') === 'all' ? 'selected' : '' }}>All</option>
                            <option value="present" {{ request('status_filter') === 'present' ? 'selected' : '' }}>Present</option>
                            <option value="late" {{ request('status_filter') === 'late' ? 'selected' : '' }}>Late</option>
                            <option value="absent" {{ request('status_filter') === 'absent' ? 'selected' : '' }}>Absent</option>
                        </select>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3 text-right">
                        <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary mr-2" style="border-radius: 8px;">Reset</a>
                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px;">Show Results</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ─── Table Section (Matching Image 2) ────────────────────────────────── --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div>
                <h4 class="mb-0 text-dark font-weight-bold" style="font-size: 1.25rem;">Attendance History</h4>
                <p class="text-muted small mb-0 mt-1">Easily manage and review all related items in this list.</p>
            </div>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.attendance.export', request()->all()) }}" class="btn btn-outline-primary" style="border-radius: 8px;">
                    <i class="fas fa-file-excel mr-1"></i> Export to Excel
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-md mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th style="min-width: 220px;">Course and Session</th>
                            <th>Instructor</th>
                            <th>Start Date</th>
                            <th>Session Provider</th>
                            <th class="text-center">Enrolled</th>
                            <th class="text-center text-success">Present</th>
                            <th class="text-center text-warning">Late</th>
                            <th class="text-center text-danger">Absent</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sessions as $session)
                            @php
                                $totalEnrolled = \App\Models\Enrollment::where('course_id', $session->course_id)
                                    ->whereIn('status', ['approved', 'completed'])
                                    ->count();
                                $sessionAbsent = max($session->absent_count, max(0, $totalEnrolled - $session->present_count - $session->late_count));
                            @endphp
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $session->title }}</div>
                                    <span class="text-muted small">{{ $session->course?->title ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-chalkboard-teacher mr-2 text-muted"></i>
                                        <span>{{ $session->instructor?->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="d-block font-weight-bold text-dark">{{ $session->scheduled_at ? $session->scheduled_at->format('M d, Y') : 'N/A' }}</span>
                                    <small class="text-muted">{{ $session->scheduled_at ? $session->scheduled_at->format('h:i A') : '' }}</small>
                                </td>
                                <td>
                                    @if ($session->meeting_provider === 'google_meet')
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-video mr-1"></i> Google Meet</span>
                                    @elseif ($session->meeting_provider === 'zoom')
                                        <span class="badge badge-info px-2 py-1"><i class="fas fa-video mr-1"></i> Zoom</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1"><i class="fas fa-link mr-1"></i> Custom Link</span>
                                    @endif
                                </td>
                                <td class="text-center font-weight-bold">{{ $totalEnrolled }}</td>
                                <td class="text-center font-weight-bold text-success">{{ $session->present_count }}</td>
                                <td class="text-center font-weight-bold text-warning">{{ $session->late_count }}</td>
                                <td class="text-center font-weight-bold text-danger">{{ $sessionAbsent }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.attendance.show', $session->id) }}" class="btn btn-sm btn-outline-info" style="border-radius: 6px;" title="View Session Attendance Sheet">
                                        <i class="fas fa-clipboard-list mr-1"></i> Attendance Sheet
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-calendar-times mb-3 d-block text-secondary" style="font-size: 32px;"></i>
                                    No live class attendance records found for the selected criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($sessions->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }} sessions
                </span>
                <div>
                    {{ $sessions->links('vendor.pagination.stisla-default') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection

