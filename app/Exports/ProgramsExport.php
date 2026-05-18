<?php

namespace App\Exports;

use App\Models\Program;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProgramsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = Program::orderBy('order')->orderBy('title');

        if (!empty($this->filters['search'])) {
            $q->where('title', 'like', "%{$this->filters['search']}%");
        }

        if (isset($this->filters['is_active'])) {
            $q->where('is_active', (bool) $this->filters['is_active']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Category', 'Location', 'Age Min', 'Age Max', 'Duration', 'Status', 'Order', 'Created'];
    }

    public function map($program): array
    {
        return [
            $program->id,
            $program->title,
            $program->category,
            $program->location,
            $program->age_min,
            $program->age_max,
            $program->duration,
            $program->is_active ? 'Active' : 'Inactive',
            $program->order,
            $program->created_at?->format('Y-m-d'),
        ];
    }
}
