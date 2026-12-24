@extends('layouts.admin')

@section('title', 'Support Tickets')

@section('breadcrumb')
    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item">Support Tickets</div>
@endsection

@push('styles')
<style>
/* Messenger layout styles adapted for Admin Console */
.eduex-admin-tickets-wrapper {
    display: flex;
    height: 700px;
    background: #ffffff;
    border-radius: 4px;
    overflow: hidden;
    position: relative;
}

.tickets-sidebar {
    width: 360px;
    min-width: 320px;
    max-width: 380px;
    border-right: 1px solid #eef2f5;
    display: flex;
    flex-direction: column;
    background: #fdfdff;
}

.tickets-sidebar-header {
    padding: 14px 16px;
    background: #ffffff;
    border-bottom: 1px solid #edf2f7;
}

.tickets-main-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #ffffff;
    min-width: 0;
}

.tickets-search-input {
    width: 100%;
    height: 36px;
    padding: 6px 12px 6px 34px;
    border-radius: 20px;
    border: 1px solid #e4e6fc;
    font-size: 13px;
    background: #fdfdff;
    transition: all 0.2s ease;
}
.tickets-search-input:focus {
    background: #ffffff;
    border-color: #6777ef;
    outline: none;
    box-shadow: 0 0 0 3px rgba(103, 119, 239, 0.15);
}

.tickets-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px;
}

.ticket-item-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none !important;
    color: #34395e !important;
    transition: all 0.15s ease;
    border: 1px solid transparent;
    margin-bottom: 4px;
}
.ticket-item-card:hover {
    background: #f4f6f9;
}
.ticket-item-card.active {
    background: #edf2fe;
    border-color: #cdd8fd;
}

.ticket-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    background: #e4e6fc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    color: #6777ef;
}

.tickets-chat-header {
    padding: 14px 20px;
    border-bottom: 1px solid #edf2f7;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.tickets-chat-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f4f6f9;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.tickets-chat-footer {
    padding: 14px 20px;
    background: #ffffff;
    border-top: 1px solid #edf2f7;
}

.ticket-context-bar {
    padding: 8px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #edf2f7;
    font-size: 12.5px;
}

.chat-bubble-admin {
    background: #6777ef;
    color: #ffffff;
    border-radius: 14px 14px 2px 14px;
    padding: 12px 16px;
    font-size: 13.5px;
    line-height: 1.5;
}

.chat-bubble-user {
    background: #ffffff;
    color: #34395e;
    border-radius: 14px 14px 14px 2px;
    padding: 12px 16px;
    font-size: 13.5px;
    line-height: 1.5;
    border: 1px solid #e4e6fc;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.chat-bubble-note {
    background: #fffbeb;
    color: #92400e;
    border-radius: 14px;
    padding: 12px 16px;
    font-size: 13.5px;
    line-height: 1.5;
    border: 1px solid #fde68a;
}

@media (max-width: 991.98px) {
    .eduex-admin-tickets-wrapper {
        height: calc(100vh - 140px);
        min-height: 520px;
    }
    .eduex-admin-tickets-wrapper.view-list .tickets-sidebar {
        width: 100%;
        max-width: 100%;
        display: flex;
        border-right: none;
    }
    .eduex-admin-tickets-wrapper.view-list .tickets-main-panel {
        display: none !important;
    }
    .eduex-admin-tickets-wrapper.view-chat .tickets-sidebar {
        display: none !important;
    }
    .eduex-admin-tickets-wrapper.view-chat .tickets-main-panel {
        width: 100%;
        display: flex;
    }
    .admin-ticket-back-btn {
        display: inline-flex !important;
    }
}

@media (min-width: 992px) {
    .admin-ticket-back-btn {
        display: none !important;
    }
}
</style>
@endpush

@section('main-content')
<!-- Overview Stat Cards -->
<div class="row mb-3">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-headset" style="font-size: 22px;"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Tickets</h4>
                </div>
                <div class="card-body">
                    {{ $metrics['total'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-clock" style="font-size: 22px;"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Open / Active</h4>
                </div>
                <div class="card-body">
                    {{ $metrics['open'] + $metrics['in_progress'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info">
                <i class="fas fa-user-graduate" style="font-size: 22px;"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Student Tickets</h4>
                </div>
                <div class="card-body">
                    {{ $metrics['student_tickets'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-chalkboard-teacher" style="font-size: 22px;"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Instructor Tickets</h4>
                </div>
                <div class="card-body">
                    {{ $metrics['instructor_tickets'] }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All-in-One Tickets Messenger Console Card -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="eduex-admin-tickets-wrapper {{ $activeTicket ? 'view-chat' : 'view-list' }}">
                    <!-- Sidebar: Filters & Tickets List -->
                    <aside class="tickets-sidebar">
        <div class="tickets-sidebar-header">
            <!-- Search & Filters Form -->
            <form action="{{ route('admin.support-tickets.index') }}" method="GET" id="adminTicketsFilterForm">
                <div class="position-relative mb-2">
                    <i class="fas fa-search position-absolute text-muted" style="left: 12px; top: 12px; font-size: 13px;"></i>
                    <input type="text" name="search" value="{{ $filters['search'] }}" class="tickets-search-input" placeholder="Search ticket #, user, subject...">
                </div>

                <!-- Role Tab Buttons -->
                <div class="d-flex gap-1 p-1 bg-light rounded-3 mb-2" style="border: 1px solid #e2e8f0;">
                    <a href="{{ route('admin.support-tickets.index', array_merge($filters, ['role' => 'all'])) }}" class="btn btn-sm flex-fill {{ ($filters['role'] ?? 'all') === 'all' ? 'btn-white shadow-sm font-weight-bold text-primary' : 'text-muted' }}" style="font-size: 11.5px; border-radius: 6px;">All</a>
                    <a href="{{ route('admin.support-tickets.index', array_merge($filters, ['role' => 'student'])) }}" class="btn btn-sm flex-fill {{ ($filters['role'] ?? '') === 'student' ? 'btn-white shadow-sm font-weight-bold text-primary' : 'text-muted' }}" style="font-size: 11.5px; border-radius: 6px;">Students</a>
                    <a href="{{ route('admin.support-tickets.index', array_merge($filters, ['role' => 'instructor'])) }}" class="btn btn-sm flex-fill {{ ($filters['role'] ?? '') === 'instructor' ? 'btn-white shadow-sm font-weight-bold text-primary' : 'text-muted' }}" style="font-size: 11.5px; border-radius: 6px;">Instructors</a>
                </div>

                <!-- Dropdowns row -->
                <div class="row g-1">
                    <div class="col-6">
                        <select name="status" class="form-control form-control-sm" style="font-size: 12px; border-radius: 8px;" onchange="this.form.submit()">
                            <option value="all" {{ ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' }}>All Statuses</option>
                            <option value="open" {{ ($filters['status'] ?? '') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved" {{ ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ ($filters['status'] ?? '') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="priority" class="form-control form-control-sm" style="font-size: 12px; border-radius: 8px;" onchange="this.form.submit()">
                            <option value="all" {{ ($filters['priority'] ?? 'all') === 'all' ? 'selected' : '' }}>All Priorities</option>
                            <option value="low" {{ ($filters['priority'] ?? '') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ ($filters['priority'] ?? '') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ ($filters['priority'] ?? '') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tickets List -->
        <div class="tickets-list">
            @forelse($tickets as $ticket)
                @php
                    $isActive = $activeTicket && (int)$activeTicket->id === (int)$ticket->id;
                @endphp
                <a href="{{ route('admin.support-tickets.show', array_merge(['support_ticket' => $ticket->id], $filters)) }}" 
                   class="ticket-item-card {{ $isActive ? 'active' : '' }}">
                    <div class="ticket-avatar">
                        @if($ticket->user->profile_photo)
                            <img src="{{ asset('storage/' . $ticket->user->profile_photo) }}" alt="{{ $ticket->user->name }}" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
                        @else
                            {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge {{ $ticket->role === 'instructor' ? 'badge-primary' : 'badge-info' }} px-2 py-1" style="font-size: 10px;">
                                {{ ucfirst($ticket->role) }}
                            </span>
                            <span class="text-muted" style="font-size: 11px;">
                                {{ $ticket->last_reply_at ? $ticket->last_reply_at->diffForHumans(null, true, true) : $ticket->created_at->diffForHumans(null, true, true) }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <strong class="text-primary font-monospace small">#{{ $ticket->ticket_number }}</strong>
                            <span class="text-dark font-weight-600 text-truncate small">{{ $ticket->user->name }}</span>
                        </div>
                        <div class="text-truncate text-secondary font-weight-500 mb-1" style="font-size: 12.5px;">
                            {{ $ticket->subject }}
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-1">
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge {{ $ticket->getStatusBadgeClass() }} px-2 py-1" style="font-size: 10px;">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                                <span class="badge {{ $ticket->getPriorityBadgeClass() }} px-2 py-1" style="font-size: 10px;">
                                    {{ ucfirst($ticket->priority) }}
                                </span>
                            </div>
                            <span class="text-muted small text-capitalize" style="font-size: 10.5px;">
                                {{ $ticket->category }}
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center py-5 px-3">
                    <i class="fas fa-headset text-muted mb-2" style="font-size: 32px;"></i>
                    <h6 class="font-weight-bold mb-1" style="font-size: 14px;">No support tickets found</h6>
                    <p class="text-muted small mb-0">Try changing your filters or search keywords.</p>
                </div>
            @endforelse
        </div>
    </aside>

    <!-- Main Content Panel: Ticket Detail & Message History -->
    <main class="tickets-main-panel">
        @if($activeTicket)
            <!-- Ticket Header Toolbar -->
            <div class="tickets-chat-header d-flex align-items-center justify-content-between p-3 px-4 border-bottom bg-white flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('admin.support-tickets.index', array_merge($filters, ['view_list_only' => 1])) }}" class="btn btn-sm btn-light border p-0 rounded-circle admin-ticket-back-btn d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Back to tickets list">
                        <i class="fas fa-arrow-left text-muted"></i>
                    </a>

                    <div class="ticket-avatar flex-shrink-0" style="width: 44px; height: 44px; border: 2px solid #eef2fe;">
                        @if($activeTicket->user->profile_photo)
                            <img src="{{ asset('storage/' . $activeTicket->user->profile_photo) }}" alt="{{ $activeTicket->user->name }}" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
                        @else
                            {{ strtoupper(substr($activeTicket->user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <h5 class="mb-0 font-weight-bold text-dark" style="font-size: 15px; line-height: 1.3;">{{ $activeTicket->subject }}</h5>
                            <span class="badge" style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; font-family: monospace; font-size: 11px; font-weight: 700; border-radius: 6px; padding: 2px 7px;">#{{ $activeTicket->ticket_number }}</span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2" style="font-size: 12px;">
                            <span class="text-dark font-weight-600">{{ $activeTicket->user->name }}</span>
                            <span class="text-muted" style="font-size: 11.5px;">&lt;{{ $activeTicket->user->email }}&gt;</span>
                            <span class="badge {{ $activeTicket->role === 'instructor' ? 'badge-primary' : 'badge-info' }} rounded-pill px-2 py-1" style="font-size: 9.5px; font-weight: 600;">
                                {{ ucfirst($activeTicket->role) }}
                            </span>
                            <span class="text-muted" style="font-size: 11.5px;">• Category: <strong class="text-dark text-capitalize">{{ $activeTicket->category }}</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Moderator Action Dropdowns -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <!-- Status Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-white border shadow-none dropdown-toggle rounded-pill px-3 py-1 font-weight-600 text-dark d-inline-flex align-items-center" style="font-size: 12px; height: 33px; background: #ffffff;" type="button" data-toggle="dropdown">
                            <span class="badge {{ $activeTicket->getStatusBadgeClass() }} rounded-pill px-2 py-1 mr-2" style="font-size: 9.5px;">{{ ucfirst(str_replace('_', ' ', $activeTicket->status)) }}</span>
                            <span class="text-muted small ml-1">Status</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 rounded-3">
                            <form action="{{ route('admin.support-tickets.status', $activeTicket->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" name="status" value="open" class="dropdown-item py-2 {{ $activeTicket->status === 'open' ? 'active font-weight-bold' : '' }}">
                                    <i class="fas fa-dot-circle text-info mr-2"></i> Open
                                </button>
                                <button type="submit" name="status" value="in_progress" class="dropdown-item py-2 {{ $activeTicket->status === 'in_progress' ? 'active font-weight-bold' : '' }}">
                                    <i class="fas fa-spinner text-warning mr-2"></i> In Progress
                                </button>
                                <button type="submit" name="status" value="resolved" class="dropdown-item py-2 {{ $activeTicket->status === 'resolved' ? 'active font-weight-bold' : '' }}">
                                    <i class="fas fa-check-circle text-success mr-2"></i> Resolved
                                </button>
                                <button type="submit" name="status" value="closed" class="dropdown-item py-2 {{ $activeTicket->status === 'closed' ? 'active font-weight-bold' : '' }}">
                                    <i class="fas fa-lock text-secondary mr-2"></i> Closed
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Priority Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-white border shadow-none dropdown-toggle rounded-pill px-3 py-1 font-weight-600 text-dark d-inline-flex align-items-center" style="font-size: 12px; height: 33px; background: #ffffff;" type="button" data-toggle="dropdown">
                            <span class="badge {{ $activeTicket->getPriorityBadgeClass() }} rounded-pill px-2 py-1 mr-2" style="font-size: 9.5px;">{{ ucfirst($activeTicket->priority) }}</span>
                            <span class="text-muted small ml-1">Priority</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 rounded-3">
                            <form action="{{ route('admin.support-tickets.priority', $activeTicket->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" name="priority" value="low" class="dropdown-item py-2 {{ $activeTicket->priority === 'low' ? 'active font-weight-bold' : '' }}">Low</button>
                                <button type="submit" name="priority" value="medium" class="dropdown-item py-2 {{ $activeTicket->priority === 'medium' ? 'active font-weight-bold' : '' }}">Medium</button>
                                <button type="submit" name="priority" value="high" class="dropdown-item py-2 {{ $activeTicket->priority === 'high' ? 'active font-weight-bold' : '' }}">High</button>
                                <button type="submit" name="priority" value="urgent" class="dropdown-item py-2 {{ $activeTicket->priority === 'urgent' ? 'active font-weight-bold' : '' }}">Urgent</button>
                            </form>
                        </div>
                    </div>

                    <!-- Assign Staff Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-white border shadow-none dropdown-toggle rounded-pill px-3 py-1 font-weight-600 text-dark d-inline-flex align-items-center gap-1" style="font-size: 12px; height: 33px; background: #ffffff;" type="button" data-toggle="dropdown">
                            <i class="fas fa-user-shield text-primary mr-1"></i>
                            <span class="text-truncate" style="max-width: 110px;">{{ $activeTicket->assignedAgent ? $activeTicket->assignedAgent->name : 'Assign Agent' }}</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 rounded-3" style="max-height: 250px; overflow-y: auto;">
                            <form action="{{ route('admin.support-tickets.assign', $activeTicket->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" name="assigned_to" value="" class="dropdown-item text-muted py-2">
                                    <i class="fas fa-user-slash mr-2"></i> Unassigned
                                </button>
                                <div class="dropdown-divider"></div>
                                @foreach($staffMembers as $staff)
                                    <button type="submit" name="assigned_to" value="{{ $staff->id }}" class="dropdown-item py-2 {{ $activeTicket->assigned_to === $staff->id ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-user-check mr-2"></i> {{ $staff->name }}
                                    </button>
                                @endforeach
                            </form>
                        </div>
                    </div>

                    <!-- Delete Ticket -->
                    <form action="{{ route('admin.support-tickets.destroy', $activeTicket->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this ticket?');" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border text-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 33px; height: 33px;" title="Delete Ticket">
                            <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Linked Context Banner (Course, Payment, Payout) -->
            @if($activeTicket->course || $activeTicket->payment || $activeTicket->withdrawal)
                <div class="ticket-context-bar d-flex flex-wrap align-items-center gap-3 px-4 py-2" style="background: #f8fafc; border-bottom: 1px solid #edf2f7; font-size: 12.5px;">
                    @if($activeTicket->course)
                        <div class="d-flex align-items-center gap-2 p-1 px-3 bg-white border rounded-pill shadow-xs">
                            <i class="fas fa-book-open text-primary"></i>
                            <span class="text-muted small">Course:</span>
                            <a href="{{ route('admin.courses.show', $activeTicket->course->id) }}" target="_blank" class="font-weight-bold text-dark text-decoration-none text-truncate" style="max-width: 280px;">
                                {{ $activeTicket->course->title }} <i class="fas fa-external-link-alt small ml-1 text-muted" style="font-size: 10px;"></i>
                            </a>
                        </div>
                    @endif

                    @if($activeTicket->payment)
                        <div class="d-flex align-items-center gap-2 p-1 px-3 bg-white border rounded-pill shadow-xs">
                            <i class="fas fa-receipt text-success"></i>
                            <span class="text-muted small">Transaction:</span>
                            <strong class="text-dark">{{ currency_code() }} {{ number_format($activeTicket->payment->amount, 2) }}</strong>
                            <span class="badge badge-light border px-2 py-1 text-uppercase" style="font-size: 10px;">{{ $activeTicket->payment->payment_method }}</span>
                            <span class="badge {{ $activeTicket->payment->status === 'completed' ? 'badge-success' : 'badge-warning' }} px-2 py-1" style="font-size: 10px;">{{ ucfirst($activeTicket->payment->status) }}</span>
                        </div>
                    @endif

                    @if($activeTicket->withdrawal)
                        <div class="d-flex align-items-center gap-2 p-1 px-3 bg-white border rounded-pill shadow-xs">
                            <i class="fas fa-hand-holding-usd text-warning"></i>
                            <span class="text-muted small">Payout:</span>
                            <strong class="text-dark">{{ $activeTicket->withdrawal->currency }} {{ number_format($activeTicket->withdrawal->amount, 2) }}</strong>
                            <span class="badge badge-light border px-2 py-1 text-uppercase" style="font-size: 10px;">{{ $activeTicket->withdrawal->method }}</span>
                            <span class="badge {{ $activeTicket->withdrawal->status === 'completed' ? 'badge-success' : 'badge-warning' }} px-2 py-1" style="font-size: 10px;">{{ ucfirst($activeTicket->withdrawal->status) }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Messages Thread Body -->
            <div class="tickets-chat-body" id="adminTicketChatBody">
                <div class="text-center my-2">
                    <span class="badge badge-light px-3 py-1 text-muted small border rounded-pill">
                        Ticket Created on {{ $activeTicket->created_at->format('M d, Y h:i A') }}
                    </span>
                </div>

                @foreach($activeTicket->messages as $msg)
                    @php
                        $isAdmin = $msg->is_admin_reply;
                        $isNote = $msg->is_internal_note;
                    @endphp
                    <div class="d-flex gap-2 {{ $isAdmin ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                        <div class="d-flex gap-2 {{ $isAdmin ? 'flex-row-reverse' : 'flex-row' }} align-items-end" style="max-width: 82%;">
                            <div class="ticket-avatar flex-shrink-0" style="width: 34px; height: 34px; font-size: 12px;">
                                @if($msg->user->profile_photo)
                                    <img src="{{ asset('storage/' . $msg->user->profile_photo) }}" alt="{{ $msg->user->name }}" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
                                @else
                                    {{ strtoupper(substr($msg->user->name, 0, 1)) }}
                                @endif
                            </div>

                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2 {{ $isAdmin ? 'justify-content-end' : 'justify-content-start' }}">
                                    <strong class="small text-dark font-weight-600" style="font-size: 12px;">{{ $msg->user->name }}</strong>
                                    @if($isNote)
                                        <span class="badge badge-warning text-dark font-weight-bold ml-1" style="font-size: 9.5px; padding: 2px 7px; border-radius: 4px;">
                                            <i class="fas fa-lock mr-1"></i> Internal Staff Note
                                        </span>
                                    @elseif($isAdmin)
                                        <span class="badge badge-primary px-2 py-1 ml-1" style="font-size: 9.5px; border-radius: 4px;">Staff Member</span>
                                    @endif
                                    <span class="text-muted ml-2" style="font-size: 11px;">{{ $msg->created_at->format('h:i A, M d') }}</span>
                                </div>

                                <div class="{{ $isNote ? 'chat-bubble-note' : ($isAdmin ? 'chat-bubble-admin' : 'chat-bubble-user') }}">
                                    {!! nl2br(e($msg->message)) !!}

                                    <!-- Attachments -->
                                    @if($msg->attachments->isNotEmpty())
                                        <div class="mt-2 pt-2 border-top {{ $isAdmin && !$isNote ? 'border-white-50' : 'border-secondary-subtle' }}">
                                            <div class="d-flex flex-column gap-1">
                                                @foreach($msg->attachments as $att)
                                                    <a href="{{ $att->url }}" target="_blank" download class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none {{ $isAdmin && !$isNote ? 'bg-white bg-opacity-10 text-white' : 'bg-white text-dark border' }}" style="font-size: 12px;">
                                                        <i class="fas fa-paperclip"></i>
                                                        <span class="text-truncate" style="max-width: 220px;">{{ $att->file_name }}</span>
                                                        <span class="opacity-75 small ml-auto">{{ $att->formatted_size }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Admin Reply Box -->
            <div class="tickets-chat-footer">
                <form action="{{ route('admin.support-tickets.reply', $activeTicket->id) }}" method="POST" enctype="multipart/form-data" class="m-0">
                    @csrf
                    <!-- File Preview Box -->
                    <div id="admin-file-preview" class="mb-2 d-flex flex-wrap gap-2" style="display: none;"></div>

                    <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_internal_note" value="1" class="custom-control-input" id="internalNoteCheck">
                            <label class="custom-control-label font-weight-bold text-warning" for="internalNoteCheck" style="font-size: 12px; cursor: pointer;">
                                <i class="fas fa-lock mr-1"></i> Private Internal Note (Visible only to staff members)
                            </label>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 6px 8px 6px 12px; transition: all 0.2s ease;">
                        <label for="admin-reply-file-input" class="m-0 text-muted" style="cursor: pointer; font-size: 16px; padding: 6px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: all 0.15s ease;" title="Attach files">
                            <i class="fas fa-paperclip"></i>
                        </label>
                        <input type="file" id="admin-reply-file-input" name="attachments[]" multiple style="display: none;" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip">

                        <input type="text" 
                               name="message" 
                               class="form-control border-0 shadow-none px-2" 
                               placeholder="Write a reply or internal note..." 
                               required 
                               autocomplete="off"
                               style="background: transparent; font-size: 13.5px; height: 38px; color: #1e293b;">

                        <button type="submit" class="btn btn-primary px-3 py-2 d-inline-flex align-items-center gap-1 font-weight-600 shadow-sm" style="border-radius: 12px; font-size: 13px; white-space: nowrap;">
                            <i class="fas fa-paper-plane mr-1"></i> <span>Send Reply</span>
                        </button>
                    </div>
                </form>
            </div>
        @else
            <!-- Desktop Empty State -->
            <div class="d-flex flex-column align-items-center justify-content-center h-100 p-5 text-center w-100">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 64px; height: 64px; background: rgba(103, 119, 239, 0.12); color: #6777ef; font-size: 28px;">
                    <i class="fas fa-headset" style="font-size: 28px;"></i>
                </div>
                <h5 class="font-weight-bold text-dark mb-2" style="font-size: 16px;">Support Tickets Console</h5>
                <p class="text-muted mb-0" style="max-width: 360px; font-size: 13.5px;">
                    Select a support ticket from the sidebar to inspect details, review linked courses or transactions, and respond to users.
                </p>
            </div>
        @endif
    </main>
</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        const chatBody = document.getElementById('adminTicketChatBody');
        if (chatBody) {
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        // Admin reply file preview chips
        $('#admin-reply-file-input').on('change', function() {
            const files = Array.from(this.files);
            const preview = $('#admin-file-preview');
            preview.empty();
            if (files.length > 0) {
                preview.show();
                files.forEach(function(file, i) {
                    preview.append(`<div class="badge badge-light border d-inline-flex align-items-center gap-1 p-2 text-dark font-weight-500" style="border-radius: 8px; font-size: 11.5px;">
                        <i class="fas fa-paperclip text-muted"></i> <span>${escapeHtml(file.name)}</span>
                        <button type="button" class="close ml-1 remove-admin-file" data-index="${i}" style="font-size: 14px; line-height: 1;">&times;</button>
                    </div>`);
                });
            } else {
                preview.hide();
            }
        });

        $(document).on('click', '.remove-admin-file', function() {
            $('#admin-reply-file-input').val('');
            $('#admin-file-preview').empty().hide();
        });
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
@endpush
@endsection
