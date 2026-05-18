<?php

namespace App\Imports;

use App\Models\DonationTier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DonationTiersImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            DonationTier::updateOrCreate(
                ['amount' => (float) $row['amount']],
                [
                    'label' => $row['label'],
                    'description' => $row['description'] ?? null,
                    'frequency_supported' => $row['frequency_supported'] ?? null,
                    'is_active' => strtolower($row['status'] ?? 'active') === 'active',
                    'order' => (int) ($row['order'] ?? 0),
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            '*.label' => ['required', 'string', 'max:255'],
            '*.amount' => ['required', 'numeric', 'min:1'],
        ];
    }
}
