<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\CareersDataTable;
use App\Exports\CareersExport;
use App\Http\Controllers\Controller;
use App\Imports\CareersImport;
use App\Models\Career;
use App\Notifications\System\OnetSyncCompletedNotification;
use App\Notifications\System\OnetSyncFailedNotification;
use App\Services\Career\CareerService;
use App\Services\Onet\OnetScraperService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CareersController extends Controller
{
    public function __construct(
        private CareerService $careerService,
        private OnetScraperService $onetScraper,
    ) {
    }

    public function index(CareersDataTable $dataTable): mixed
    {
        return $dataTable->render('cms.careers.index');
    }

    public function create(): View
    {
        return view('cms.careers.form', ['career' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'education_level' => 'nullable|in:high_school,associate,bachelor,master,doctorate,certificate,vocational',
            'onet_code' => 'nullable|string|max:20|unique:careers,onet_code',
            'location' => 'nullable|in:onsite,remote,hybrid',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $this->careerService->store($data, $request->file('image'));

        return redirect()->route('cms.careers.index')->with('success', 'Career created successfully.');
    }

    public function edit(Career $career): View
    {
        return view('cms.careers.form', compact('career'));
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'education_level' => 'nullable|in:high_school,associate,bachelor,master,doctorate,certificate,vocational',
            'onet_code' => 'nullable|string|max:20|unique:careers,onet_code,' . $career->id,
            'location' => 'nullable|in:onsite,remote,hybrid',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $this->careerService->update(
            $career,
            $data,
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return redirect()->route('cms.careers.index')->with('success', 'Career updated successfully.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        $this->careerService->destroy($career);
        return redirect()->route('cms.careers.index')->with('success', 'Career deleted.');
    }

    /** POST /cms/careers/sync-onet — trigger O*NET sync manually */
    public function syncOnet(Request $request): RedirectResponse
    {
        $limit = (int) $request->input('limit', 50);

        try {
            $stats = $this->onetScraper->sync($limit);
            $admins = User::role(['Super Admin', 'Admin'])->get();
            Notification::send($admins, new OnetSyncCompletedNotification($stats));

            $msg = "O*NET sync done — Created: {$stats['created']}, Updated: {$stats['updated']}, Failed: {$stats['failed']}";
            return redirect()->route('cms.careers.index')->with('success', $msg);
        } catch (\Throwable $e) {
            $admins = User::role(['Super Admin', 'Admin'])->get();
            Notification::send($admins, new OnetSyncFailedNotification($e->getMessage()));

            return redirect()->route('cms.careers.index')->with('error', 'O*NET sync failed: ' . $e->getMessage());
        }
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'careers_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new CareersExport($request->only(['search', 'is_active'])), $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new CareersImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Careers imported successfully.');
    }
}

