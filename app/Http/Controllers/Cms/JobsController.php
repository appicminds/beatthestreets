<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\JobApplicationsDataTable;
use App\DataTables\JobsDataTable;
use App\Exports\JobApplicationsExport;
use App\Exports\JobsExport;
use App\Http\Controllers\Controller;
use App\Imports\JobsImport;
use App\Models\Department;
use App\Models\Job;
use App\Models\JobApplication;
use App\Services\Job\JobService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class JobsController extends Controller
{
    public function __construct(private JobService $jobService)
    {
    }

    public function index(JobsDataTable $dataTable): mixed
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        return $dataTable->render('cms.jobs.index', compact('departments'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        return view('cms.jobs.form', ['job' => null, 'departments' => $departments]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|in:onsite,remote,hybrid,wfh',
            'type' => 'required|in:full-time,part-time,internship,contract',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
            'department_id' => 'nullable|exists:departments,id',
            'google_form_url' => 'nullable|url|max:500',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();
        $data['is_paid'] = $request->boolean('is_paid');
        $data['is_active'] = $request->boolean('is_active');

        $this->jobService->store($data, $request->file('cover_image'));

        return redirect()->route('cms.jobs.index')->with('success', 'Job created successfully.');
    }

    public function edit(Job $job): View
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        return view('cms.jobs.form', compact('job', 'departments'));
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|in:onsite,remote,hybrid,wfh',
            'type' => 'required|in:full-time,part-time,internship,contract',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
            'department_id' => 'nullable|exists:departments,id',
            'google_form_url' => 'nullable|url|max:500',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['is_paid'] = $request->boolean('is_paid');
        $data['is_active'] = $request->boolean('is_active');

        $this->jobService->update(
            $job,
            $data,
            $request->file('cover_image'),
            $request->boolean('remove_cover_image')
        );

        return redirect()->route('cms.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->jobService->destroy($job);
        return redirect()->route('cms.jobs.index')->with('success', 'Job deleted.');
    }

    public function applications(JobApplicationsDataTable $dataTable): mixed
    {
        $jobs = Job::orderBy('title')->get(['id', 'title']);
        return $dataTable->render('cms.jobs.applications', compact('jobs'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,interviewed,accepted,rejected',
        ]);

        $this->jobService->updateApplicationStatus($application, $data['status']);

        return back()->with('success', 'Application status updated.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'jobs_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new JobsExport($request->only(['search', 'is_active'])), $filename);
    }

    public function exportApplications(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'job_applications_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new JobApplicationsExport($request->only(['job_id', 'status'])), $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new JobsImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Jobs imported successfully.');
    }
}

