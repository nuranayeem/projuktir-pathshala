<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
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
     * Display instructor support tickets
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->is_approved) {
            return redirect()->route('instructor.pending');
        }

        $filters = [
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'search' => $request->query('search', ''),
        ];

        $tickets = $this->ticketService->getFilteredTicketsForUser($user, $filters);
        $metrics = $this->ticketService->getMetrics($user);
        $eligibleCourses = $this->ticketService->getUserEligibleCourses($user);
        $eligiblePayments = $this->ticketService->getUserEligiblePayments($user);
        $eligibleWithdrawals = $this->ticketService->getUserEligibleWithdrawals($user);

        $activeTicket = null;
        if ($request->filled('ticket_id')) {
            $activeTicket = SupportTicket::where('user_id', $user->id)
                ->with([
                    'assignedAgent',
                    'course',
                    'payment',
                    'withdrawal',
                    'messages' => function ($q) {
                        $q->where('is_internal_note', false)->orderBy('created_at', 'asc');
                    },
                    'messages.user',
                    'messages.attachments',
                ])->find($request->query('ticket_id'));
        }

        if (!$activeTicket && $tickets->isNotEmpty() && !$request->has('view_list_only')) {
            $activeTicket = SupportTicket::where('user_id', $user->id)
                ->with([
                    'assignedAgent',
                    'course',
                    'payment',
                    'withdrawal',
                    'messages' => function ($q) {
                        $q->where('is_internal_note', false)->orderBy('created_at', 'asc');
                    },
                    'messages.user',
                    'messages.attachments',
                ])->find($tickets->first()->id);
        }

        return view('instructor.support-tickets.index', compact(
            'user',
            'tickets',
            'filters',
            'metrics',
            'activeTicket',
            'eligibleCourses',
            'eligiblePayments',
            'eligibleWithdrawals'
        ));
    }

    /**
     * View a specific ticket
     */
    public function show($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->is_approved) {
            return redirect()->route('instructor.pending');
        }

        $ticket = SupportTicket::where('user_id', $user->id)
            ->with([
                'assignedAgent',
                'course',
                'payment',
                'withdrawal',
                'messages' => function ($q) {
                    $q->where('is_internal_note', false)->orderBy('created_at', 'asc');
                },
                'messages.user',
                'messages.attachments',
            ])->findOrFail($id);

        $filters = [
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'search' => $request->query('search', ''),
        ];

        $tickets = $this->ticketService->getFilteredTicketsForUser($user, $filters);
        $metrics = $this->ticketService->getMetrics($user);
        $eligibleCourses = $this->ticketService->getUserEligibleCourses($user);
        $eligiblePayments = $this->ticketService->getUserEligiblePayments($user);
        $eligibleWithdrawals = $this->ticketService->getUserEligibleWithdrawals($user);
        $activeTicket = $ticket;

        return view('instructor.support-tickets.index', compact(
            'user',
            'tickets',
            'filters',
            'metrics',
            'activeTicket',
            'eligibleCourses',
            'eligiblePayments',
            'eligibleWithdrawals'
        ));
    }

    /**
     * Store a newly created support ticket
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|in:course,payout,payment,technical,account,general',
            'priority' => 'required|string|in:low,medium,high,urgent',
            'message' => 'required|string|max:10000',
            'course_id' => 'nullable|exists:courses,id',
            'payment_id' => 'nullable|exists:payments,id',
            'withdrawal_id' => 'nullable|exists:instructor_withdrawals,id',
            'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx,zip,txt|max:10240',
        ]);

        $files = $request->file('attachments') ?? [];

        $ticket = $this->ticketService->createTicket($user, [
            'subject' => $request->input('subject'),
            'category' => $request->input('category'),
            'priority' => $request->input('priority'),
            'message' => $request->input('message'),
            'course_id' => $request->input('course_id'),
            'payment_id' => $request->input('payment_id'),
            'withdrawal_id' => $request->input('withdrawal_id'),
        ], $files);

        ToastMagic::success('Support ticket created successfully. Our team will review your inquiry!');

        return redirect()->route('instructor.support-tickets.show', ['support_ticket' => $ticket->id]);
    }

    /**
     * Reply to an existing support ticket
     */
    public function reply(Request $request, $id)
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'message' => 'required|string|max:10000',
            'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx,zip,txt|max:10240',
        ]);

        $files = $request->file('attachments') ?? [];

        $this->ticketService->replyTicket(
            $ticket,
            $user,
            $request->input('message'),
            $files,
            false // not admin
        );

        ToastMagic::success('Your reply has been sent.');

        return redirect()->route('instructor.support-tickets.show', ['support_ticket' => $ticket->id]);
    }

    /**
     * Close a support ticket
     */
    public function close($id)
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)->findOrFail($id);

        $this->ticketService->updateStatus($ticket, SupportTicket::STATUS_CLOSED, $user);

        ToastMagic::success('Support ticket marked as closed.');

        return back();
    }
}
