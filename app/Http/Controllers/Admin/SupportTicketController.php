<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\SupportTicketService;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function __construct(
        protected SupportTicketService $ticketService
    ) {}

    /**
     * Display unified all-in-one support tickets console
     */
    public function index(Request $request)
    {
        $filters = [
            'role' => $request->query('role', 'all'),
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'category' => $request->query('category', 'all'),
            'search' => $request->query('search', ''),
        ];

        $tickets = $this->ticketService->getFilteredTicketsForAdmin($filters);
        $metrics = $this->ticketService->getMetrics();
        $staffMembers = User::where('role', 'admin')->orderBy('name', 'asc')->get(['id', 'name', 'email', 'profile_photo']);

        $activeTicket = null;
        if ($request->filled('ticket_id')) {
            $activeTicket = SupportTicket::with([
                'user',
                'assignedAgent',
                'course',
                'payment',
                'withdrawal',
                'messages.user',
                'messages.attachments',
            ])->find($request->query('ticket_id'));
        }

        if (!$activeTicket && $tickets->isNotEmpty() && !$request->has('view_list_only')) {
            $activeTicket = SupportTicket::with([
                'user',
                'assignedAgent',
                'course',
                'payment',
                'withdrawal',
                'messages.user',
                'messages.attachments',
            ])->find($tickets->first()->id);
        }

        return view('admin.support-tickets.index', compact('tickets', 'filters', 'metrics', 'activeTicket', 'staffMembers'));
    }

    /**
     * View a specific support ticket
     */
    public function show($id, Request $request)
    {
        $ticket = SupportTicket::with([
            'user',
            'assignedAgent',
            'course',
            'payment',
            'withdrawal',
            'messages.user',
            'messages.attachments',
        ])->findOrFail($id);

        $filters = [
            'role' => $request->query('role', 'all'),
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'category' => $request->query('category', 'all'),
            'search' => $request->query('search', ''),
        ];

        $tickets = $this->ticketService->getFilteredTicketsForAdmin($filters);
        $metrics = $this->ticketService->getMetrics();
        $staffMembers = User::where('role', 'admin')->orderBy('name', 'asc')->get(['id', 'name', 'email', 'profile_photo']);
        $activeTicket = $ticket;

        return view('admin.support-tickets.index', compact('tickets', 'filters', 'metrics', 'activeTicket', 'staffMembers'));
    }

    /**
     * Post a reply to ticket
     */
    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'message' => 'required|string|max:10000',
            'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx,zip,txt|max:10240',
            'is_internal_note' => 'nullable|boolean',
        ]);

        $user = Auth::user();
        $files = $request->file('attachments') ?? [];
        $isInternalNote = $request->boolean('is_internal_note');

        $this->ticketService->replyTicket(
            $ticket,
            $user,
            $request->input('message'),
            $files,
            true, // isAdmin
            $isInternalNote
        );

        ToastMagic::success($isInternalNote ? 'Internal note added successfully.' : 'Reply sent successfully.');

        return redirect()->route('admin.support-tickets.show', ['support_ticket' => $ticket->id]);
    }

    /**
     * Update ticket status
     */
    public function updateStatus(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $this->ticketService->updateStatus($ticket, $request->input('status'), Auth::user());

        ToastMagic::success('Ticket status updated to ' . ucfirst(str_replace('_', ' ', $request->input('status'))) . '.');

        return back();
    }

    /**
     * Update ticket priority
     */
    public function updatePriority(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $this->ticketService->updatePriority($ticket, $request->input('priority'));

        ToastMagic::success('Ticket priority updated to ' . ucfirst($request->input('priority')) . '.');

        return back();
    }

    /**
     * Assign ticket to staff agent
     */
    public function assign(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $this->ticketService->assignTicket($ticket, $request->input('assigned_to'));

        ToastMagic::success('Ticket assignment updated successfully.');

        return back();
    }

    /**
     * Delete a ticket
     */
    public function destroy($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->delete();

        ToastMagic::success('Support ticket deleted successfully.');

        return redirect()->route('admin.support-tickets.index');
    }
}
