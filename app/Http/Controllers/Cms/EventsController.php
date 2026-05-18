<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\EventRegistrationsDataTable;
use App\DataTables\EventsDataTable;
use App\Exports\EventRegistrationsExport;
use App\Exports\EventsExport;
use App\Http\Controllers\Controller;
use App\Imports\EventsImport;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EventsController extends Controller
{
    public function index(EventsDataTable $dataTable)
    {
        return $dataTable->render('cms.events.index');
    }

    public function create()
    {
        $categories = EventCategory::orderBy('name')->get();
        return view('cms.events.form', ['event' => null, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        Event::create($data);
        return redirect()->route('cms.events.index')->with('success', 'Event created.');
    }

    public function edit(Event $event)
    {
        $categories = EventCategory::orderBy('name')->get();
        return view('cms.events.form', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validated($request, $event);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $event->update($data);
        return redirect()->route('cms.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('cms.events.index')->with('success', 'Event deleted.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|max:4096']);
        $path = $request->file('image')->store('event-images', 'public');
        return response()->json(['url' => asset(Storage::url($path))]);
    }

    // ── Registrations ────────────────────────────────────────────────────────

    public function registrations(EventRegistrationsDataTable $dataTable)
    {
        $events = Event::orderBy('start_date', 'desc')->get(['id', 'title']);
        return $dataTable->render('cms.events.registrations', compact('events'));
    }

    public function updateRegistrationStatus(Request $request, EventRegistration $registration)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled,waitlisted']);
        $registration->update(['status' => $request->status]);
        return back()->with('success', 'Registration status updated.');
    }

    // ── Categories ───────────────────────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:event_categories,slug',
            'color' => 'nullable|string|max:30',
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $cat = EventCategory::create($data);
        return response()->json(['id' => $cat->id, 'name' => $cat->name]);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function validated(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:events,slug' . ($event ? ",{$event->id}" : ''),
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:event_categories,id',
            'location' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'image' => 'nullable|string|max:500',
            'google_form_url' => 'nullable|url|max:500',
            'registration_type' => 'nullable|in:internal,google_form,external',
            'external_registration_url' => 'nullable|url|max:500',
            'capacity' => 'nullable|integer|min:1',
            'is_paid' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'is_cancelled' => 'boolean',
            'is_featured' => 'boolean',
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'events_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new EventsExport($request->only(['search', 'status'])), $filename);
    }

    public function exportRegistrations(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'event_registrations_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new EventRegistrationsExport($request->only(['event_id', 'status'])), $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new EventsImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Events imported successfully.');
    }
}
