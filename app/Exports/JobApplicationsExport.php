<?php

namespace App\Exports;

use App\Models\JobApplication;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JobApplicationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = JobApplication::with(['job', 'reviewedBy'])->orderBy('created_at', 'desc');

        if (!empty($this->filters['job_id'])) {
            $q->where('job_id', $this->filters['job_id']);
        }

        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Applicant Name', 'Applicant Email', 'Role', 'Job Title', 'Status', 'Reviewed By', 'Applied At'];
    }

    public function map($app): array
    {
        return [
            $app->id,
            $app->applicant_name,
            $app->applicant_email,
            $app->applicant_role,
            $app->job?->title,
            $app->status,
            $app->reviewedBy?->name,
            $app->created_at?->format('Y-m-d H:i'),
        ];
    }
}
