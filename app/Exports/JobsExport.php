<?php

namespace App\Exports;

use App\Models\Job;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JobsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = Job::with('department')->withCount('applications')->orderBy('created_at', 'desc');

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
        return ['ID', 'Title', 'Type', 'Location', 'Paid', 'Department', 'Applications', 'Status', 'Created'];
    }

    public function map($job): array
    {
        return [
            $job->id,
            $job->title,
            $job->type,
            $job->location,
            $job->is_paid ? 'Yes' : 'No',
            $job->department?->name,
            $job->applications_count,
            $job->is_active ? 'Active' : 'Inactive',
            $job->created_at?->format('Y-m-d'),
        ];
    }
}
