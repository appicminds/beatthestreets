<?php

namespace App\Exports;

use App\Models\Testimonial;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TestimonialsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        return Testimonial::orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return ['ID', 'Author', 'Role', 'Company', 'Content', 'Rating', 'Featured', 'Status', 'Created'];
    }

    public function map($testimonial): array
    {
        return [
            $testimonial->id,
            $testimonial->author,
            $testimonial->role,
            $testimonial->company,
            $testimonial->content,
            $testimonial->rating,
            $testimonial->featured ? 'Yes' : 'No',
            $testimonial->is_active ? 'Active' : 'Inactive',
            $testimonial->created_at?->format('Y-m-d'),
        ];
    }
}
