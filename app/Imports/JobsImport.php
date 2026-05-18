<?php

namespace App\Imports;

use App\Models\Job;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class JobsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            Job::create([
                'title' => $row['title'],
                'slug' => Str::slug($row['title']) . '-' . time(),
                'description' => $row['description'] ?? '',
                'location' => $row['location'] ?? null,
                'type' => $row['type'] ?? 'full-time',
                'is_paid' => strtolower($row['paid'] ?? 'no') === 'yes',
                'is_active' => strtolower($row['status'] ?? 'active') === 'active',
                'google_form_url' => $row['google_form_url'] ?? null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            '*.title' => ['required', 'string', 'max:255'],
            '*.type' => ['nullable', 'in:full-time,part-time,internship,contract'],
            '*.location' => ['nullable', 'in:onsite,remote,hybrid,wfh'],
        ];
    }
}
