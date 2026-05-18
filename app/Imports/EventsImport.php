<?php

namespace App\Imports;

use App\Models\Event;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EventsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            Event::create([
                'title' => $row['title'],
                'slug' => Str::slug($row['title']) . '-' . time(),
                'description' => $row['description'] ?? '',
                'location' => $row['location'] ?? null,
                'start_date' => $row['start_date'] ?? null,
                'end_date' => $row['end_date'] ?? null,
                'capacity' => $row['capacity'] ?? null,
                'is_paid' => strtolower($row['paid'] ?? 'no') === 'yes',
                'price' => $row['price'] ?? null,
                'is_active' => strtolower($row['status'] ?? 'active') === 'active',
                'registration_type' => $row['registration_type'] ?? 'internal',
            ]);
        }
    }

    public function rules(): array
    {
        return [
            '*.title' => ['required', 'string', 'max:255'],
            '*.start_date' => ['nullable', 'date'],
            '*.end_date' => ['nullable', 'date'],
            '*.capacity' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
