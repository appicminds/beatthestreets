<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\GalleryImage;
use App\Models\ImpactVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * GET /api/v1/events
     * Filters: search, category_id, is_paid, location, upcoming, past, featured
     */
    public function index(Request $request)
    {
        $query = Event::active()->with('category')->withCount('registrations');

        if ($search = $request->search) {
            $query->where(fn($q) => $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"));
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('is_paid')) {
            $query->where('is_paid', (bool) $request->is_paid);
        }
        if ($request->location) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->scope === 'upcoming') {
            $query->upcoming();
        } elseif ($request->scope === 'past') {
            $query->where('start_date', '<', now());
        } elseif ($request->featured) {
            $query->featured();
        } else {
            $query->orderBy('start_date', 'asc');
        }

        $events = $query->paginate($request->per_page ?? 12);

        return ApiResponse::success($events->through(fn($e) => $this->formatEvent($e)));
    }

    /**
     * GET /api/v1/events/upcoming
     */
    public function upcoming(Request $request)
    {
        $limit = min((int) ($request->limit ?? 6), 20);
        $events = Event::active()->upcoming()->with('category')->withCount('registrations')->limit($limit)->get();
        return ApiResponse::success($events->map(fn($e) => $this->formatEvent($e)));
    }

    /**
     * GET /api/v1/events/{slug}
     */
    public function show(string $slug)
    {
        $event = Event::active()->with('category')->withCount('registrations')->where('slug', $slug)->firstOrFail();
        return ApiResponse::success($this->formatEvent($event, true));
    }

    /**
     * POST /api/v1/events/{slug}/register
     */
    public function register(Request $request, string $slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();

        // If using Google Form or external, just return redirect URL
        if ($event->registration_type === 'google_form' && $event->google_form_url) {
            return ApiResponse::success(['redirect_url' => $event->google_form_url], 'Registration via Google Form.');
        }
        if ($event->registration_type === 'external' && $event->external_registration_url) {
            return ApiResponse::success(['redirect_url' => $event->external_registration_url], 'Registration via external link.');
        }

        // Internal registration
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        // Capacity check
        if ($event->capacity) {
            $confirmed = $event->registrations()->whereIn('status', ['confirmed', 'pending'])->count();
            if ($confirmed >= $event->capacity) {
                // Waitlist
                $reg = EventRegistration::create([
                    ...$data,
                    'event_id' => $event->id,
                    'user_id' => auth()->id(),
                    'status' => 'waitlisted',
                    'is_waitlisted' => true,
                    'ticket_code' => strtoupper(Str::random(8)),
                    'registered_at' => now(),
                ]);
                return ApiResponse::success(['status' => 'waitlisted', 'ticket_code' => $reg->ticket_code], 'Added to waitlist.');
            }
        }

        $existing = EventRegistration::where('event_id', $event->id)->where('email', $data['email'])->first();
        if ($existing) {
            return ApiResponse::error('You are already registered for this event.', 422);
        }

        $reg = EventRegistration::create([
            ...$data,
            'event_id' => $event->id,
            'user_id' => auth()->id(),
            'status' => 'confirmed',
            'ticket_code' => strtoupper(Str::random(8)),
            'registered_at' => now(),
        ]);

        return ApiResponse::success(['status' => 'confirmed', 'ticket_code' => $reg->ticket_code], 'Registration confirmed.');
    }

    /**
     * GET /api/v1/events/my-registrations
     */
    public function myRegistrations(Request $request)
    {
        $regs = EventRegistration::where('user_id', auth()->id())
            ->with('event.category')
            ->orderBy('registered_at', 'desc')
            ->paginate($request->per_page ?? 10);

        return ApiResponse::success($regs);
    }

    /**
     * DELETE /api/v1/events/registrations/{id}
     */
    public function cancelRegistration(EventRegistration $registration)
    {
        if ($registration->user_id !== auth()->id()) {
            return ApiResponse::error('Unauthorized.', 403);
        }
        $registration->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        return ApiResponse::success(null, 'Registration cancelled.');
    }

    /**
     * GET /api/v1/events/impact
     */
    public function impactVideos()
    {
        $videos = ImpactVideo::active()->ordered()->get()->map(fn($v) => [
            'id' => $v->id,
            'title' => $v->title,
            'description' => $v->description,
            'video_url' => $v->video_url,
            'thumbnail' => $v->auto_thumbnail,
        ]);
        return ApiResponse::success($videos);
    }

    /**
     * GET /api/v1/events/gallery
     */
    public function gallery(Request $request)
    {
        $query = GalleryImage::active()->ordered()->with('event');
        if ($request->event_id) {
            $query->where('event_id', $request->event_id);
        }
        $images = $query->get()->map(fn($g) => [
            'id' => $g->id,
            'title' => $g->title,
            'caption' => $g->caption,
            'image' => $g->image,
            'event' => $g->event ? ['id' => $g->event->id, 'title' => $g->event->title] : null,
        ]);
        return ApiResponse::success($images);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function formatEvent(Event $event, bool $detailed = false): array
    {
        $data = [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'description' => $event->description,
            'category' => $event->category ? ['id' => $event->category->id, 'name' => $event->category->name, 'color' => $event->category->color] : null,
            'location' => $event->location,
            'address' => $event->address,
            'start_date' => $event->start_date?->toIso8601String(),
            'end_date' => $event->end_date?->toIso8601String(),
            'image' => $event->image,
            'registration_type' => $event->registration_type,
            'google_form_url' => $event->registration_type === 'google_form' ? $event->google_form_url : null,
            'external_registration_url' => $event->registration_type === 'external' ? $event->external_registration_url : null,
            'capacity' => $event->capacity,
            'registrations_count' => $event->registrations_count ?? null,
            'is_paid' => $event->is_paid,
            'price' => $event->is_paid ? $event->price : null,
            'is_featured' => $event->is_featured,
            'is_cancelled' => $event->is_cancelled,
        ];

        return $data;
    }
}
