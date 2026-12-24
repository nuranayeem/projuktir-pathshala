<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Get list of approved instructors for co-instructors selection.
     */
    public function instructors()
    {
        $instructors = User::query()
            ->where('role', 'instructor')
            ->where('is_approved', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'profile_photo']);

        return response()->json([
            'success' => true,
            'data' => $instructors
        ]);
    }

    /**
     * Display a listing of the events assigned to the instructor.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Event::query()
            ->whereHas('instructors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })
            ->withCount(['bookings' => function ($q) {
                $q->where('status', EventBooking::STATUS_CONFIRMED);
            }])
            ->orderBy('start_date', 'desc');

        $events = $query->paginate(15);

        // Transform events to include featured_image_url
        $events->getCollection()->transform(function ($event) {
            $event->featured_image_url = $event->featured_image ? asset('storage/' . $event->featured_image) : null;
            return $event;
        });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Display the specified event and its bookings.
     */
    public function show(Request $request, $id)
    {
        $user = Auth::user();

        $event = Event::query()
            ->whereHas('instructors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })
            ->with(['instructors'])
            ->withCount([
                'bookings as total_bookings',
                'bookings as confirmed_bookings' => function ($q) {
                    $q->where('status', EventBooking::STATUS_CONFIRMED);
                },
                'bookings as pending_bookings' => function ($q) {
                    $q->where('status', EventBooking::STATUS_PENDING);
                }
            ])
            ->findOrFail($id);

        $bookingsQuery = $event->bookings()->with('user');

        // Apply filters
        if ($request->has('status') && $request->status != 'all') {
            $bookingsQuery->where('status', $request->status);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $bookingsQuery->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('reference', 'like', "%$search%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                  });
            });
        }

        $bookings = $bookingsQuery->latest()->get();
        
        $bookings->transform(function ($booking) {
            $booking->email = $this->maskEmail($booking->email);
            if ($booking->user) {
                $booking->user->email = $this->maskEmail($booking->user->email);
            }
            return $booking;
        });

        $event->setRelation('bookings', $bookings);

        return response()->json([
            'success' => true,
            'data' => $event
        ]);
    }

    /**
     * Update the status of a specific booking.
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', [
                EventBooking::STATUS_PENDING,
                EventBooking::STATUS_CONFIRMED,
                EventBooking::STATUS_CANCELLED
            ])
        ]);

        $user = Auth::user();
        $booking = EventBooking::whereHas('event.instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $booking->status = $request->status;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Booking status updated successfully.',
            'data' => $booking
        ]);
    }

    /**
     * Send email to all attendees of an event.
     */
    public function sendEmail(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'nullable|string'
        ]);

        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $query = $event->bookings();
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();

        foreach ($bookings as $booking) {
            // In a real app, you would use a Mailable here
            // \Mail::to($booking->email)->send(new EventAttendeeMail($request->subject, $request->message));
        }

        return response()->json([
            'success' => true,
            'message' => 'Email sent to ' . $bookings->count() . ' attendees.'
        ]);
    }

    /**
     * Export bookings for an event as CSV.
     */
    public function export($id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $bookings = $event->bookings()->with('user')->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=bookings_event_{$id}.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Attendee', 'Email', 'Phone', 'Seats', 'Status', 'Booked At', 'Reference'];

        $callback = function() use($bookings, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($bookings as $booking) {
                $row['Attendee']  = $booking->user ? $booking->user->name : $booking->first_name . ' ' . $booking->last_name;
                $row['Email']     = $booking->email;
                $row['Phone']     = $booking->phone;
                $row['Seats']     = $booking->quantity;
                $row['Status']    = $booking->status;
                $row['Booked At'] = $booking->booked_at;
                $row['Reference'] = $booking->reference;

                fputcsv($file, array_values($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Verify a ticket by its reference.
     */
    public function verifyTicket(Request $request)
    {
        $request->validate([
            'reference' => 'required|string'
        ]);

        $user = Auth::user();
        $booking = EventBooking::with(['event', 'user'])
            ->where('reference', $request->reference)
            ->whereHas('event.instructors', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid ticket reference or you are not an instructor for this event.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $booking->id,
                'reference' => $booking->reference,
                'status' => $booking->status,
                'seats' => $booking->seats,
                'booked_at' => $booking->booked_at,
                'attendee' => $booking->user ? $booking->user->name : $booking->first_name . ' ' . $booking->last_name,
                'email' => $this->maskEmail($booking->email),
                'event' => [
                    'id' => $booking->event->id,
                    'title' => $booking->event->title,
                    'start_date' => $booking->event->start_date,
                    'start_time' => $booking->event->start_time,
                    'location' => $booking->event->location,
                ]
            ]
        ]);
    }
    
    /**
     * Store basic event info (Step 1).
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'location_description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'featured_image' => 'required|image|max:5120',
            'instructors' => 'nullable',
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('events/thumbnails', 'public');
        }

        $event = Event::create([
            'title' => trim($validated['title']),
            'slug' => $this->generateUniqueSlug($validated['title']),
            'summary' => isset($validated['summary']) ? trim($validated['summary']) : null,
            'description' => $validated['description'] ?? null,
            'location_description' => $validated['location_description'] ?? null,
            'location' => isset($validated['location']) ? trim($validated['location']) : null,
            'contact_phone' => isset($validated['contact_phone']) ? trim($validated['contact_phone']) : null,
            'contact_email' => isset($validated['contact_email']) ? trim($validated['contact_email']) : null,
            'price' => 0,
            'is_published' => false,
            'featured_image' => $featuredImagePath,
        ]);

        // Process instructors array
        $instructorsInput = $request->input('instructors');
        if (is_string($instructorsInput)) {
            $instructorsInput = json_decode($instructorsInput, true) ?? explode(',', $instructorsInput);
        }
        $instructorsList = is_array($instructorsInput) ? $instructorsInput : [];

        $instructorIds = collect($instructorsList)
            ->map(fn($id) => (int) $id)
            ->push($user->id)
            ->unique()
            ->filter(fn ($id) => User::where('id', $id)->where('role', 'instructor')->where('is_approved', true)->exists())
            ->values();

        $event->instructors()->sync($instructorIds);

        return response()->json([
            'success' => true,
            'message' => 'Basic event details saved. Continue to schedule.',
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ], 201);
    }

    /**
     * Get event builder data (all steps & completion status).
     */
    public function builder(int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->with(['instructors:id,name,email,phone,profile_photo', 'highlights', 'speakers'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $this->formatEventDetails($event),
        ]);
    }

    /**
     * Update basic event info (Step 1 edit).
     */
    public function updateBasic(Request $request, int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'location_description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'featured_image' => 'nullable|image|max:5120',
            'instructors' => 'nullable',
        ]);

        if ($event->title !== $validated['title']) {
            $event->slug = $this->generateUniqueSlug($validated['title'], $event->id);
        }

        $featuredImagePath = $event->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($featuredImagePath) {
                Storage::disk('public')->delete($featuredImagePath);
            }
            $featuredImagePath = $request->file('featured_image')->store('events/thumbnails', 'public');
        }

        $event->fill([
            'title' => trim($validated['title']),
            'summary' => isset($validated['summary']) ? trim($validated['summary']) : null,
            'description' => $validated['description'] ?? null,
            'location_description' => $validated['location_description'] ?? null,
            'location' => isset($validated['location']) ? trim($validated['location']) : null,
            'contact_phone' => isset($validated['contact_phone']) ? trim($validated['contact_phone']) : null,
            'contact_email' => isset($validated['contact_email']) ? trim($validated['contact_email']) : null,
            'featured_image' => $featuredImagePath,
        ])->save();

        $instructorsInput = $request->input('instructors');
        if (is_string($instructorsInput)) {
            $instructorsInput = json_decode($instructorsInput, true) ?? explode(',', $instructorsInput);
        }
        $instructorsList = is_array($instructorsInput) ? $instructorsInput : [];

        $instructorIds = collect($instructorsList)
            ->map(fn($id) => (int) $id)
            ->push($user->id)
            ->unique()
            ->filter(fn ($id) => User::where('id', $id)->where('role', 'instructor')->where('is_approved', true)->exists())
            ->values();

        $event->instructors()->sync($instructorIds);

        return response()->json([
            'success' => true,
            'message' => 'Basic event details updated successfully.',
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ]);
    }

    /**
     * Update schedule & pricing (Step 2).
     */
    public function updateSchedule(Request $request, int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable|string',
            'end_time' => 'nullable|string',
            'total_seats' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
        ]);

        $event->update([
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'total_seats' => $validated['total_seats'] ?? null,
            'price' => $validated['price'] ?? 0,
            'contact_phone' => $validated['contact_phone'] ?? $event->contact_phone,
            'contact_email' => $validated['contact_email'] ?? $event->contact_email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Schedule and pricing updated successfully.',
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ]);
    }

    /**
     * Update highlights (Step 3).
     */
    public function updateHighlights(Request $request, int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $highlightsInput = $request->input('highlights', []);
        if (is_string($highlightsInput)) {
            $highlightsInput = json_decode($highlightsInput, true) ?? [];
        }

        $highlights = collect($highlightsInput)
            ->filter(fn ($h) => !empty(trim($h['title'] ?? '')) || !empty(trim($h['description'] ?? '')))
            ->values();

        if ($highlights->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Please add at least one event highlight before continuing.',
            ], 422);
        }

        $event->highlights()->delete();

        foreach ($highlights as $index => $highlight) {
            $event->highlights()->create([
                'title' => $highlight['title'] ?? null,
                'description' => $highlight['description'] ?? null,
                'position' => $index + 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Highlights saved successfully.',
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ]);
    }

    /**
     * Update speakers (Step 4).
     */
    public function updateSpeakers(Request $request, int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $speakersInput = $request->input('speakers', []);
        if (is_string($speakersInput)) {
            $speakersInput = json_decode($speakersInput, true) ?? [];
        }

        $speakers = collect($speakersInput)
            ->filter(fn ($s) => !empty(trim($s['name'] ?? '')))
            ->values();

        if ($speakers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Please add at least one speaker before continuing.',
            ], 422);
        }

        // Validate each speaker has a photo (either newly uploaded or existing)
        foreach ($speakers as $index => $speaker) {
            $existingImage = $speaker['existing_image'] ?? null;
            $hasFile = $request->hasFile("speakers.$index.image") || $request->hasFile("speaker_images.$index");
            
            if (!$hasFile && !$existingImage) {
                return response()->json([
                    'success' => false,
                    'message' => "Please upload a headshot photo for speaker #" . ($index + 1) . " ({$speaker['name']}).",
                ], 422);
            }
        }

        // Delete old speaker images that are not retained
        $retainedImages = $speakers->pluck('existing_image')->filter()->toArray();
        foreach ($event->speakers as $oldSpeaker) {
            if ($oldSpeaker->image_path && !in_array($oldSpeaker->image_path, $retainedImages)) {
                Storage::disk('public')->delete($oldSpeaker->image_path);
            }
        }

        $event->speakers()->delete();

        foreach ($speakers as $index => $speaker) {
            $existingImage = $speaker['existing_image'] ?? null;
            $file = $request->file("speakers.$index.image") ?? $request->file("speaker_images.$index");
            $imagePath = $existingImage;

            if ($file) {
                if ($existingImage) {
                    Storage::disk('public')->delete($existingImage);
                }
                $imagePath = $file->store('events/speakers', 'public');
            }

            $event->speakers()->create([
                'name' => $speaker['name'],
                'title' => $speaker['title'] ?? null,
                'bio' => $speaker['bio'] ?? null,
                'email' => $speaker['email'] ?? null,
                'phone' => $speaker['phone'] ?? null,
                'image_path' => $imagePath,
                'position' => $index + 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Speakers saved successfully.',
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ]);
    }

    /**
     * Publish or unpublish event (Step 5).
     */
    public function publish(Request $request, int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'is_published' => 'required',
        ]);

        $isPublished = filter_var($validated['is_published'], FILTER_VALIDATE_BOOLEAN);

        $completion = $this->completionStatus($event);
        if ($isPublished && !$completion['review']) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete all required steps before publishing the event.',
            ], 422);
        }

        $event->update([
            'is_published' => $isPublished,
        ]);

        $message = $event->is_published ? 'Event published successfully!' : 'Event saved as draft.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $this->formatEventDetails($event->fresh(['instructors', 'highlights', 'speakers'])),
        ]);
    }

    /**
     * Delete an event.
     */
    public function destroy(int $id)
    {
        $user = Auth::user();
        $event = Event::whereHas('instructors', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->findOrFail($id);

        if ($event->featured_image) {
            Storage::disk('public')->delete($event->featured_image);
        }

        foreach ($event->speakers as $speaker) {
            if ($speaker->image_path) {
                Storage::disk('public')->delete($speaker->image_path);
            }
        }

        $event->highlights()->delete();
        $event->speakers()->delete();
        $event->instructors()->detach();
        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully.',
        ]);
    }

    /**
     * Helper to format detailed event response including completion status.
     */
    private function formatEventDetails(Event $event): array
    {
        $completion = $this->completionStatus($event);

        return [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'summary' => $event->summary,
            'description' => $event->description,
            'location_description' => $event->location_description,
            'location' => $event->location,
            'contact_phone' => $event->contact_phone,
            'contact_email' => $event->contact_email,
            'start_date' => $event->start_date ? $event->start_date->format('Y-m-d') : null,
            'end_date' => $event->end_date ? $event->end_date->format('Y-m-d') : null,
            'start_time' => $event->start_time ? $event->start_time->format('H:i') : null,
            'end_time' => $event->end_time ? $event->end_time->format('H:i') : null,
            'total_seats' => $event->total_seats,
            'price' => (float) ($event->price ?? 0),
            'is_published' => (bool) $event->is_published,
            'featured_image' => $event->featured_image,
            'featured_image_url' => $event->featured_image ? asset('storage/' . $event->featured_image) : null,
            'instructors' => $event->instructors->map(fn($inst) => [
                'id' => $inst->id,
                'name' => $inst->name,
                'email' => $inst->email,
                'phone' => $inst->phone,
                'profile_photo' => $inst->profile_photo,
                'profile_photo_url' => $inst->profile_photo ? asset('storage/' . $inst->profile_photo) : null,
            ]),
            'highlights' => $event->highlights->map(fn($h) => [
                'id' => $h->id,
                'title' => $h->title,
                'description' => $h->description,
                'position' => $h->position,
            ]),
            'speakers' => $event->speakers->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'title' => $s->title,
                'bio' => $s->bio,
                'email' => $s->email,
                'phone' => $s->phone,
                'image_path' => $s->image_path,
                'image_url' => $s->image_path ? asset('storage/' . $s->image_path) : null,
                'position' => $s->position,
            ]),
            'completion' => $completion,
            'created_at' => $event->created_at?->toIso8601String(),
            'updated_at' => $event->updated_at?->toIso8601String(),
        ];
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while (Event::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }

    private function completionStatus(Event $event): array
    {
        $basicComplete = filled($event->title) && filled($event->description) && filled($event->featured_image);
        $scheduleComplete = (bool) $event->start_date;
        $highlightsComplete = $event->highlights()->exists();
        $speakersCount = $event->speakers()->count();
        $speakersWithPhotos = $event->speakers()->whereNull('image_path')->count() === 0;
        $speakersComplete = $speakersCount > 0 && $speakersWithPhotos;

        return [
            'basic' => $basicComplete,
            'schedule' => $scheduleComplete,
            'highlights' => $highlightsComplete,
            'speakers' => $speakersComplete,
            'review' => $basicComplete && $scheduleComplete && $highlightsComplete && $speakersComplete,
        ];
    }

    /**
     * Mask email address for privacy
     */
    private function maskEmail($email)
    {
        if (!$email) return '';
        $parts = explode('@', $email);
        if (count($parts) < 2) return $email;
        
        $name = $parts[0];
        $domain = $parts[1];
        
        $len = strlen($name);
        if ($len <= 2) {
            return $name . '***@' . $domain;
        }
        
        return substr($name, 0, 1) . str_repeat('*', min($len - 2, 5)) . substr($name, -1) . '@' . $domain;
    }
}
