<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\UsersDataTable;
use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Imports\UsersImport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('cms.users.index', [
            'roles' => Role::orderBy('name')->pluck('name', 'id'),
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
        ]);
    }

    public function show(User $user)
    {
        $user->load('roles');
        return view('cms.users.show', compact('user'));
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'User status updated.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'users_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(
            new UsersExport($request->only(['search', 'status'])),
            $filename
        );
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new UsersImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Users imported successfully.');
    }
}
