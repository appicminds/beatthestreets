<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\ResourcesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResourcesController extends Controller
{
    public function index(ResourcesDataTable $dataTable): mixed
    {
        return $dataTable->render('cms.resources.index');
    }

    public function create(): View
    {
        return view('cms.resources.form', ['resource' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'thumbnail' => 'nullable|string|max:500',
            'type' => 'required|in:link,pdf,video,document',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Resource::create($data);

        return redirect()->route('cms.resources.index')->with('success', 'Resource created.');
    }

    public function edit(Resource $resource): View
    {
        return view('cms.resources.form', compact('resource'));
    }

    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'thumbnail' => 'nullable|string|max:500',
            'type' => 'required|in:link,pdf,video,document',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $resource->update($data);

        return redirect()->route('cms.resources.index')->with('success', 'Resource updated.');
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        $resource->delete();
        return redirect()->route('cms.resources.index')->with('success', 'Resource deleted.');
    }

    public function uploadThumbnail(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
        ]);

        $path = $request->file('image')->store('resource-thumbnails', 'public');

        return response()->json(['url' => Storage::url($path)]);
    }
}
