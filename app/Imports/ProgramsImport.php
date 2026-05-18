<?php

namespace App\Imports;

use App\Models\Program;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProgramsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            Program::create([
                'title' => $row['title'],
                'slug' => Str::slug($row['title']),
                'description' => $row['description'] ?? '',
                'category' => $row['category'] ?? null,
                'location' => $row['location'] ?? null,
                'age_min' => $row['age_min'] ?? null,
                'age_max' => $row['age_max'] ?? null,
                'duration' => $row['duration'] ?? null,
                'is_active' => strtolower($row['status'] ?? 'active') === 'active',
                'order' => (int) ($row['order'] ?? 0),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            '*.title' => ['required', 'string', 'max:255'],
            '*.age_min' => ['nullable', 'integer', 'min:0'],
            '*.age_max' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
