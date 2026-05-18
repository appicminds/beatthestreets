<?php

namespace App\Exports;

use App\Models\DonationTier;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationTiersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        return DonationTier::orderBy('order');
    }

    public function headings(): array
    {
        return ['ID', 'Label', 'Amount ($)', 'Description', 'Frequency Supported', 'Status', 'Order', 'Created'];
    }

    public function map($tier): array
    {
        return [
            $tier->id,
            $tier->label,
            number_format($tier->amount, 2),
            $tier->description,
            $tier->frequency_supported,
            $tier->is_active ? 'Active' : 'Inactive',
            $tier->order,
            $tier->created_at?->format('Y-m-d'),
        ];
    }
}
