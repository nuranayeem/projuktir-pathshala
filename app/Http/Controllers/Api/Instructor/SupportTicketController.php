<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Services\SupportTicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function __construct(
        protected SupportTicketService $ticketService
    ) {}

    /**
     * Get paginated list of instructor's support tickets with metrics and filtering
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $filters = [
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'search' => $request->query('search', ''),
            'per_page' => $request->query('per_page', 15),
        ];

        $tickets = $this->ticketService->getFilteredTicketsForUser($user, $filters);
        $metrics = $this->ticketService->getMetrics($user);

        return response()->json([
            'success' => true,
            'data' => [
                'tickets' => $tickets->items(),
                'pagination' => [
                    'current_page' => $tickets->currentPage(),
                    'last_page' => $tickets->lastPage(),
                    'per_page' => $tickets->perPage(),
                    'total' => $tickets->total(),
                ],
                'metrics' => $metrics,
            ],
        ]);
    }

    /**
     * Get context data for instructor (courses, payouts/withdrawals, payments)
     */
    public function contextData(Request $request): JsonResponse
    {
        $user = Auth::user();
        $courses = $this->ticketService->getUserEligibleCourses($user);
        $payments = $this->ticketService->getUserEligiblePayments($user);
        $withdrawals = $this->ticketService->getUserEligibleWithdrawals($user);

        return response()->json([
            'success' => true,
            'data' => [
                'courses' => $courses,
                'payments' => $payments,
                'withdrawals' => $withdrawals,
                'categories' => [
                    ['value' => 'general', 'label' => 'General Inquiry'],
                    ['value' => 'course', 'label' => 'Course Management / Content'],
                    ['value' => 'payout', 'label' => 'Payout & Withdrawal Issue'],
                    ['value' => 'payment', 'label' => 'Student Payment / Revenue'],
                    ['value' => 'technical', 'label' => 'Technical Support'],
                    ['value' => 'account', 'label' => 'Instructor Account & Verification'],
                ],
                'priorities' => [
                    ['value' => 'low', 'label' => 'Low'],
                    ['value' => 'medium', 'label' => 'Medium'],
                    ['value' => 'high', 'label' => 'High'],
                    ['value' => 'urgent', 'label' => 'Urgent'],
                ],
            ],
        ]);
    }

    /**
     * Show single ticket details and conversation thread
     */
    public function show($id): JsonResponse
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)
            ->with([
                'assignedAgent:id,name,email,profile_photo',
                'course:id,title,featured_image',
                'payment:id,amount,payment_method,status,created_at',
                'withdrawal:id,amount,currency,method,status,created_at',
                'messages' => function ($q) {
                    $q->where('is_internal_note', false)->orderBy('created_at', 'asc');
                },
                'messages.user:id,name,email,profile_photo,role',
                'messages.attachments',
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $ticket,
        ]);
    }

    /**
     * Create a new support ticket
     */
    public function store(Request $request): JsonResponse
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

        $files = [];
        if ($request->hasFile('attachments')) {
            $att = $request->file('attachments');
            $files = is_array($att) ? $att : [$att];
        } elseif ($request->hasFile('files')) {
            $att = $request->file('files');
            $files = is_array($att) ? $att : [$att];
        }

        $ticket = $this->ticketService->createTicket($user, [
            'subject' => $request->input('subject'),
            'category' => $request->input('category'),
            'priority' => $request->input('priority'),
            'message' => $request->input('message'),
            'course_id' => $request->input('course_id'),
            'payment_id' => $request->input('payment_id'),
            'withdrawal_id' => $request->input('withdrawal_id'),
        ], $files);

        $ticket->load([
            'assignedAgent:id,name,email,profile_photo',
            'course:id,title,featured_image',
            'payment:id,amount,payment_method,status,created_at',
            'withdrawal:id,amount,currency,method,status,created_at',
            'messages' => function ($q) {
                $q->where('is_internal_note', false)->orderBy('created_at', 'asc');
            },
            'messages.user:id,name,email,profile_photo,role',
            'messages.attachments',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Support ticket created successfully.',
            'data' => $ticket,
        ], 201);
    }

    /**
     * Reply to ticket
     */
    public function reply(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'message' => 'required|string|max:10000',
            'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx,zip,txt|max:10240',
        ]);

        $files = [];
        if ($request->hasFile('attachments')) {
            $att = $request->file('attachments');
            $files = is_array($att) ? $att : [$att];
        } elseif ($request->hasFile('files')) {
            $att = $request->file('files');
            $files = is_array($att) ? $att : [$att];
        }

        $message = $this->ticketService->replyTicket(
            $ticket,
            $user,
            $request->input('message'),
            $files,
            false
        );

        $message->load([
            'user:id,name,email,profile_photo,role',
            'attachments',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply sent successfully.',
            'data' => $message,
            'ticket_status' => $ticket->fresh()->status,
        ]);
    }

    /**
     * Close ticket
     */
    public function close($id): JsonResponse
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)->findOrFail($id);

        $ticket = $this->ticketService->updateStatus($ticket, SupportTicket::STATUS_CLOSED, $user);

        return response()->json([
            'success' => true,
            'message' => 'Support ticket marked as closed.',
            'data' => $ticket,
        ]);
    }
}
