<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\TeamMembersDataTable;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(TeamMembersDataTable $dataTable): mixed
    {
        return $dataTable->render('cms.team.index');
    }

    public function create(): View
    {
        return view('cms.team.form', ['member' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'social_links.linkedin' => 'nullable|url|max:500',
            'social_links.twitter' => 'nullable|url|max:500',
            'social_links.instagram' => 'nullable|url|max:500',
            'social_links.facebook' => 'nullable|url|max:500',
            'social_links.website' => 'nullable|url|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['social_links'] = array_filter($request->input('social_links', []), fn($v) => !empty($v));

        TeamMember::create($data);

        return redirect()->route('cms.team.index')->with('success', 'Team member created.');
    }

    public function edit(TeamMember $member): View
    {
        return view('cms.team.form', compact('member'));
    }

    public function update(Request $request, TeamMember $member): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'social_links.linkedin' => 'nullable|url|max:500',
            'social_links.twitter' => 'nullable|url|max:500',
            'social_links.instagram' => 'nullable|url|max:500',
            'social_links.facebook' => 'nullable|url|max:500',
            'social_links.website' => 'nullable|url|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['social_links'] = array_filter($request->input('social_links', []), fn($v) => !empty($v));

        $member->update($data);

        return redirect()->route('cms.team.index')->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        $member->delete();
        return redirect()->route('cms.team.index')->with('success', 'Team member deleted.');
    }

    public function uploadPhoto(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $path = $request->file('image')->store('team-photos', 'public');

        return response()->json(['url' => Storage::url($path)]);
    }
}
