@extends('layouts.instructor')

@section('content')
<div class="eduex-assignments-container">
    {{-- Header Area --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h3 class="eduex-greeting-title mb-0" style="font-size: 22px;">Live Class Attendance</h3>
            </div>
            <p class="text-muted mb-0 small">Monitor student live attendance, track join times, and review session participation.</p>
        </div>
        <div>
            <a href="{{ route('instructor.attendance.export', request()->all()) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 small fw-bold">
                <i class="hgi-stroke hgi-download-04 me-1"></i> Export to Excel / CSV
            </a>
        </div>
    </div>

    {{-- 4 KPI Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Total Records</span>
                    <span class="badge rounded-circle p-2" style="background: #e0f2fe; color: #0284c7;"><i class="hgi-stroke hgi-user-multiple"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ number_format($statistics['total_attendance']) }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Present</span>
                    <span class="badge rounded-circle p-2" style="background: #dcfce7; color: #16a34a;"><i class="hgi-stroke hgi-checkmark-circle-01"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-success">{{ number_format($statistics['present_count']) }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Late</span>
                    <span class="badge rounded-circle p-2" style="background: #ffedd5; color: #ea580c;"><i class="hgi-stroke hgi-time-02"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-warning">{{ number_format($statistics['late_count']) }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white" style="border: 1px solid #eef2f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Absent</span>
                    <span class="badge rounded-circle p-2" style="background: #f1f5f9; color: #64748b;"><i class="hgi-stroke hgi-cancel-01"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-secondary">{{ number_format($statistics['absent_count']) }}</h3>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4" style="border: 1px solid #eef2f6 !important;">
        <form action="{{ route('instructor.attendance.index') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm rounded-3" value="{{ request('start_date') }}">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">End Date</label>
                    <input type="date" name="end_date" class="form-control form-control-sm rounded-3" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small text-muted fw-bold mb-1">Course</label>
                    <select name="course_id" class="form-select form-select-sm rounded-3">
                        <option value="">All Courses</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                                {{ Str::limit($c->title, 35) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 w-100">
                        <i class="hgi-stroke hgi-search-01 me-1"></i> Filter
                    </button>
                    <a href="{{ route('instructor.attendance.index') }}" class="btn btn-light btn-sm rounded-3">Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Sessions Table --}}
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4" style="border: 1px solid #eef2f6 !important;">
        @if ($sessions->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                        <tr class="text-muted small text-uppercase fw-bold">
                            <th style="min-width: 200px;">Session Title</th>
                            <th>Course</th>
                            <th>Scheduled Time</th>
                            <th>Provider</th>
                            <th class="text-center">Enrolled</th>
                            <th class="text-center text-success">Present</th>
                            <th class="text-center text-warning">Late</th>
                            <th class="text-center text-danger">Absent</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sessions as $session)
                            @php
                                $totalEnrolled = \App\Models\Enrollment::where('course_id', $session->course_id)
                                    ->whereIn('status', ['approved', 'completed'])
                                    ->count();
                                $sessionAbsent = max($session->absent_count, max(0, $totalEnrolled - $session->present_count - $session->late_count));
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $session->title }}</div>
                                </td>
                                <td>
                                    <span class="small text-muted">{{ Str::limit($session->course?->title ?? 'N/A', 30) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block small">{{ $session->scheduled_at ? $session->scheduled_at->format('M d, Y') : 'N/A' }}</span>
                                    <span class="text-muted small" style="font-size: 11px;">{{ $session->scheduled_at ? $session->scheduled_at->format('h:i A') : '' }}</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 small fw-semibold" style="background: #f1f5f9; color: #475569;">
                                        {{ $session->provider_label }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold">{{ $totalEnrolled }}</td>
                                <td class="text-center fw-bold text-success">{{ $session->present_count }}</td>
                                <td class="text-center fw-bold text-warning">{{ $session->late_count }}</td>
                                <td class="text-center fw-bold text-danger">{{ $sessionAbsent }}</td>
                                <td class="text-end">
                                    <a href="{{ route('instructor.attendance.show', $session->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="hgi-stroke hgi-clipboard me-1"></i> Attendance Sheet
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($sessions->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <span class="text-muted small">Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }}</span>
                    <div>{{ $sessions->links() }}</div>
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="hgi-stroke hgi-calendar-03 mb-3 d-block" style="font-size: 36px; color: #cbd5e1;"></i>
                <h5 class="fw-bold text-dark">No attendance records found</h5>
                <p class="small mb-0">Attendance history will be compiled once students join your live classes.</p>
            </div>
        @endif
    </div>
</div>
@endsection

