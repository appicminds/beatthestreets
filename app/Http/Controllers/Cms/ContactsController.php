<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\ContactsDataTable;
use App\Exports\ContactSubmissionsExport;
use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ContactsController extends Controller
{
    public function index(ContactsDataTable $dataTable)
    {
        $counts = ContactSubmission::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $dataTable->render('cms.contacts.index', compact('counts'));
    }

    public function updateStatus(Request $request, ContactSubmission $contact)
    {
        $request->validate([
            'status' => 'required|in:new,read,replied,archived',
            'notes' => 'nullable|string|max:1000',
        ]);

        $contact->update([
            'status' => $request->status,
            'notes' => $request->input('notes', $contact->notes),
            'replied_by' => $request->status === 'replied' ? auth()->id() : $contact->replied_by,
        ]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(ContactSubmission $contact)
    {
        $contact->delete();

        return back()->with('success', 'Submission deleted.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'contacts_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new ContactSubmissionsExport($request->only(['status'])), $filename);
    }
}

