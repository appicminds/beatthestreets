<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\ImpactVideosDataTable;
use App\Http\Controllers\Controller;
use App\Models\ImpactVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImpactVideosController extends Controller
{
    public function index(ImpactVideosDataTable $dataTable)
    {
        return $dataTable->render('cms.impact.index');
    }

    public function create()
    {
        return view('cms.impact.form', ['video' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        ImpactVideo::create($data);
        return redirect()->route('cms.impact.index')->with('success', 'Impact video added.');
    }

    public function edit(ImpactVideo $video)
    {
        return view('cms.impact.form', compact('video'));
    }

    public function update(Request $request, ImpactVideo $video)
    {
        $video->update($this->validated($request));
        return redirect()->route('cms.impact.index')->with('success', 'Impact video updated.');
    }

    public function destroy(ImpactVideo $video)
    {
        $video->delete();
        return redirect()->route('cms.impact.index')->with('success', 'Video deleted.');
    }

    public function uploadThumbnail(Request $request)
    {
        $request->validate(['image' => 'required|image|max:3072']);
        $path = $request->file('image')->store('impact-thumbnails', 'public');
        return response()->json(['url' => Storage::disk('public')->url($path)]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'required|url|max:500',
            'thumbnail' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }
}
