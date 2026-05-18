<?php

namespace App\Exports;

use App\Models\Career;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CareersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = Career::orderBy('name');

        if (!empty($this->filters['search'])) {
            $q->where('name', 'like', "%{$this->filters['search']}%");
        }

        if (isset($this->filters['is_active'])) {
            $q->where('is_active', (bool) $this->filters['is_active']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Education Level', 'Location', 'O*NET Code', 'Salary Range', 'Status', 'Created'];
    }

    public function map($career): array
    {
        return [
            $career->id,
            $career->name,
            $career->education_level,
            $career->location,
            $career->onet_code,
            $career->salary_range,
            $career->is_active ? 'Active' : 'Inactive',
            $career->created_at?->format('Y-m-d'),
        ];
    }
}
