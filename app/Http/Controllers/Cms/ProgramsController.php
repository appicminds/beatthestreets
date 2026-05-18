<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\ProgramsDataTable;
use App\Exports\ProgramsExport;
use App\Http\Controllers\Controller;
use App\Imports\ProgramsImport;
use App\Models\Program;
use App\Models\ProgramSection;
use App\Services\Program\ProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProgramsController extends Controller
{
    public function __construct(private ProgramService $programs)
    {
    }

    public function index(ProgramsDataTable $dataTable): mixed
    {
        return $dataTable->render('cms.programs.index');
    }

    public function create(): View
    {
        return view('cms.programs.form', [
            'program' => null,
            'sections' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'cover_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|url|max:500',
            'location' => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'age_min' => 'nullable|integer|min:0',
            'age_max' => 'nullable|integer|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'sections_json' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $sectionsJson = $data['sections_json'] ?? '[]';
        unset($data['sections_json']);

        $program = $this->programs->store($data);
        $this->saveSections($program, $sectionsJson);

        return redirect()->route('cms.programs.index')->with('success', 'Program created successfully.');
    }

    public function edit(Program $program): View
    {
        return view('cms.programs.form', [
            'program' => $program,
            'sections' => $program->allSections()->get()->toArray(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'cover_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|url|max:500',
            'location' => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'age_min' => 'nullable|integer|min:0',
            'age_max' => 'nullable|integer|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'sections_json' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $sectionsJson = $data['sections_json'] ?? '[]';
        unset($data['sections_json']);

        $this->programs->update($program, $data);
        $this->saveSections($program, $sectionsJson);

        return redirect()->route('cms.programs.index')->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->programs->destroy($program);
        return redirect()->route('cms.programs.index')->with('success', 'Program deleted.');
    }

    // ─── Image Upload ──────────────────────────────────────────────────────────

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
        ]);

        $path = $request->file('image')->store('program-images', 'public');

        return response()->json(['url' => Storage::url($path)]);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function saveSections(Program $program, string $json): void
    {
        $sections = json_decode($json, true);
        if (!is_array($sections)) {
            return;
        }

        $program->allSections()->delete();

        foreach ($sections as $i => $sec) {
            $layout = in_array($sec['layout'] ?? '', ['image-right', 'image-left', 'text-only'])
                ? $sec['layout']
                : 'image-right';

            ProgramSection::create([
                'program_id' => $program->id,
                'title' => $sec['title'] ?? null,
                'content' => $sec['content'] ?? null,
                'image' => $sec['image'] ?? null,
                'layout' => $layout,
                'order' => $i,
                'is_active' => isset($sec['is_active']) ? (bool) $sec['is_active'] : true,
            ]);
        }
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'programs_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new ProgramsExport($request->only(['search', 'is_active'])), $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new ProgramsImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Programs imported successfully.');
    }
}

