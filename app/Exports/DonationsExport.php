<?php

namespace App\Exports;

use App\Models\Donation;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = Donation::with('user')->orderBy('created_at', 'desc');

        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['frequency'])) {
            $q->where('frequency', $this->filters['frequency']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Donor Name', 'Donor Email', 'Amount ($)', 'Frequency', 'Status', 'Stripe Payment ID', 'Donated At'];
    }

    public function map($donation): array
    {
        return [
            $donation->id,
            $donation->user?->name ?? $donation->donor_name,
            $donation->user?->email ?? $donation->donor_email,
            number_format($donation->amount, 2),
            $donation->frequency,
            $donation->status,
            $donation->stripe_payment_id,
            $donation->created_at?->format('Y-m-d H:i'),
        ];
    }
}
