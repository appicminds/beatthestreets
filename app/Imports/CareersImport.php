<?php

namespace App\Imports;

use App\Models\Career;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CareersImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $identifier = !empty($row['onet_code'])
                ? ['onet_code' => $row['onet_code']]
                : ['slug' => Str::slug($row['name'])];

            Career::updateOrCreate($identifier, [
                'name' => $row['name'],
                'slug' => Str::slug($row['name']),
                'description' => $row['description'] ?? null,
                'education_level' => $row['education_level'] ?? null,
                'location' => $row['location'] ?? null,
                'onet_code' => $row['onet_code'] ?? null,
                'salary_range' => $row['salary_range'] ?? null,
                'is_active' => strtolower($row['status'] ?? 'active') === 'active',
            ]);
        }
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.education_level' => ['nullable', 'in:high_school,associate,bachelor,master,doctorate,certificate,vocational'],
            '*.location' => ['nullable', 'in:onsite,remote,hybrid'],
        ];
    }
}
