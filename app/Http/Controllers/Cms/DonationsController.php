<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\DonationsDataTable;
use App\DataTables\DonationTiersDataTable;
use App\Exports\DonationsExport;
use App\Exports\DonationTiersExport;
use App\Http\Controllers\Controller;
use App\Imports\DonationTiersImport;
use App\Models\Donation;
use App\Models\DonationTier;
use App\Services\Stripe\StripeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\DataTables;

class DonationsController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
    }

    // ── Donations ─────────────────────────────────────────────────────────────

    public function index(DonationsDataTable $dataTable)
    {
        return $dataTable->render('cms.donations.index');
    }

    public function refund(Donation $donation): RedirectResponse
    {
        if ($donation->status !== 'paid') {
            return back()->with('error', 'Only paid donations can be refunded.');
        }

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            \Stripe\Refund::create(['payment_intent' => $donation->stripe_payment_intent_id]);
            $donation->update(['status' => 'refunded']);
            return back()->with('success', 'Donation refunded successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Refund failed: ' . $e->getMessage());
        }
    }

    // ── Donation Tiers ────────────────────────────────────────────────────────

    public function tiers(DonationTiersDataTable $dataTable)
    {
        return $dataTable->render('cms.donations.tiers');
    }

    public function createTier(): View
    {
        return view('cms.donations.tier-form');
    }

    public function storeTier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1|max:100000',
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'frequency_supported' => 'array',
            'frequency_supported.*' => 'in:one_time,monthly,quarterly,annually',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['frequency_supported'] = $data['frequency_supported'] ?? [];

        DonationTier::create($data);

        return redirect()->route('cms.donations.tiers.index')->with('success', 'Tier created successfully.');
    }

    public function editTier(DonationTier $tier): View
    {
        return view('cms.donations.tier-form', compact('tier'));
    }

    public function updateTier(Request $request, DonationTier $tier): RedirectResponse
    {
        $data = $request->validate([
            'label' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1|max:100000',
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'frequency_supported' => 'array',
            'frequency_supported.*' => 'in:one_time,monthly,quarterly,annually',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['frequency_supported'] = $data['frequency_supported'] ?? [];

        $tier->update($data);

        return redirect()->route('cms.donations.tiers.index')->with('success', 'Tier updated successfully.');
    }

    public function destroyTier(DonationTier $tier): RedirectResponse
    {
        $tier->delete();
        return redirect()->route('cms.donations.tiers.index')->with('success', 'Tier deleted.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $format = $request->input('format', 'xlsx');
        $filename = 'donations_' . now()->format('Ymd_His') . '.' . $format;

        return Excel::download(new DonationsExport($request->only(['status', 'frequency'])), $filename);
    }

    public function exportTiers(): BinaryFileResponse
    {
        $filename = 'donation_tiers_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new DonationTiersExport(), $filename);
    }

    public function importTiers(Request $request): RedirectResponse
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls|max:5120']);

        $import = new DonationTiersImport();
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();
        if ($failures->isNotEmpty()) {
            $errors = $failures->map(
                fn($f) => "Row {$f->row()}: " . implode(', ', $f->errors())
            )->toArray();

            return back()->with('import_errors', $errors)->with('error', count($errors) . ' row(s) failed validation.');
        }

        return back()->with('success', 'Donation tiers imported successfully.');
    }
}
