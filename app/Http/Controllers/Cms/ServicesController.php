<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\ServicesDataTable;
use App\Exports\ServicesExport;
use App\Http\Controllers\Controller;
use App\Imports\ServicesImport;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ServicesController extends Controller
{
    public function index(ServicesDataTable $dataTable): mixed
    {
        return $dataTable->render('cms.services.index');
    }

    public function create(): View
    {
        return view('cms.services.form', ['service' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

        Service::create($data);

        return redirect()->route('cms.services.index')->with('success', 'Service created.');
    }

    public function edit(Service $service): View
    {
        return view('cms.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

        $service->update($data);

        return redirect()->route('cms.services.index')->with('success', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('cms.services.index')->with('success', 'Service deleted.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
        ]);

        $path = $request->file('image')->store('service-images', 'public');

        return response()->json(['url' => Storage::url($path)]);
    }

    public function export(): BinaryFileResponse
    {
        $filename = 'services_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new ServicesExport(), $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new ServicesImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Services imported successfully.');
    }
}
