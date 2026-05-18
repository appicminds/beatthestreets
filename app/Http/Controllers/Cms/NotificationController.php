<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\NotificationsDataTable;
use App\DataTables\NotificationTemplatesDataTable;
use App\Exports\NotificationsExport;
use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class NotificationController extends Controller
{
    public function index(NotificationsDataTable $dataTable)
    {
        $stats = [
            'total' => DB::table('notifications')->count(),
            'unread' => DB::table('notifications')->whereNull('read_at')->count(),
            'today' => DB::table('notifications')->whereDate('created_at', today())->count(),
        ];

        return $dataTable->render('cms.notifications.index', compact('stats'));
    }

    public function templates(NotificationTemplatesDataTable $dataTable)
    {
        $total = NotificationTemplate::count();
        $active = NotificationTemplate::where('is_active', true)->count();

        return $dataTable->render('cms.notifications.templates', compact('total', 'active'));
    }

    public function createTemplate()
    {
        return view('cms.notifications.templates.create');
    }

    public function storeTemplate(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:100', 'unique:notification_templates,key', 'regex:/^[a-z0-9_]+$/'],
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body_html' => ['required', 'string'],
            'body_text' => ['nullable', 'string'],
            'variables' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $data['variables'] = $this->parseVariables($request->input('variables', ''));
        $data['is_active'] = $request->boolean('is_active', true);

        NotificationTemplate::create($data);

        return redirect()->route('cms.notifications.templates.index')
            ->with('success', 'Template "' . $data['name'] . '" created successfully.');
    }

    public function editTemplate(NotificationTemplate $template)
    {
        return view('cms.notifications.templates.edit', compact('template'));
    }

    public function updateTemplate(Request $request, NotificationTemplate $template)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body_html' => ['required', 'string'],
            'body_text' => ['nullable', 'string'],
            'variables' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $data['variables'] = $this->parseVariables($request->input('variables', ''));
        $data['is_active'] = $request->boolean('is_active', true);

        $template->update($data);

        return redirect()->route('cms.notifications.templates.index')
            ->with('success', 'Template "' . $template->name . '" updated successfully.');
    }

    public function destroyTemplate(NotificationTemplate $template)
    {
        $name = $template->name;
        $template->delete();

        return redirect()->route('cms.notifications.templates.index')
            ->with('success', 'Template "' . $name . '" deleted.');
    }

    /**
     * Parse a newline/comma-separated variable string into a clean array.
     */
    private function parseVariables(?string $input): array
    {
        if ($input === null || trim($input) === '') {
            return [];
        }
        return array_values(array_filter(
            array_map('trim', preg_split('/[\n,]+/', $input))
        ));
    }

    public function export(): BinaryFileResponse
    {
        $filename = 'notifications_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new NotificationsExport(), $filename);
    }
}

