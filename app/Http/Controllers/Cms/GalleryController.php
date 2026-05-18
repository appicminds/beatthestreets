<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\GalleryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(GalleryDataTable $dataTable)
    {
        $events = Event::orderBy('start_date', 'desc')->get(['id', 'title']);
        return $dataTable->render('cms.gallery.index', compact('events'));
    }

    public function create()
    {
        $events = Event::orderBy('start_date', 'desc')->get(['id', 'title']);
        return view('cms.gallery.form', ['image' => null, 'events' => $events]);
    }

    public function store(Request $request)
    {
        GalleryImage::create($this->validated($request));
        return redirect()->route('cms.gallery.index')->with('success', 'Image added to gallery.');
    }

    public function edit(GalleryImage $image)
    {
        $events = Event::orderBy('start_date', 'desc')->get(['id', 'title']);
        return view('cms.gallery.form', compact('image', 'events'));
    }

    public function update(Request $request, GalleryImage $image)
    {
        $image->update($this->validated($request));
        return redirect()->route('cms.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryImage $image)
    {
        $image->delete();
        return redirect()->route('cms.gallery.index')->with('success', 'Image deleted.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|max:5120']);
        $path = $request->file('image')->store('gallery', 'public');
        return response()->json(['url' => Storage::disk('public')->url($path)]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
            'image' => 'required|string|max:500',
            'event_id' => 'nullable|exists:events,id',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }
}
