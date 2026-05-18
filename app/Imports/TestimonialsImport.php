<?php

namespace App\Imports;

use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TestimonialsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            Testimonial::create([
                'author' => $row['author'],
                'role' => $row['role'] ?? null,
                'company' => $row['company'] ?? null,
                'content' => $row['content'],
                'rating' => (int) ($row['rating'] ?? 5),
                'featured' => strtolower($row['featured'] ?? 'no') === 'yes',
                'is_active' => strtolower($row['status'] ?? 'active') === 'active',
            ]);
        }
    }

    public function rules(): array
    {
        return [
            '*.author' => ['required', 'string', 'max:255'],
            '*.content' => ['required', 'string'],
            '*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }
}
