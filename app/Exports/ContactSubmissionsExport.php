<?php

namespace App\Exports;

use App\Models\ContactSubmission;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ContactSubmissionsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = ContactSubmission::orderBy('created_at', 'desc');

        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Subject', 'Message', 'Status', 'Submitted At'];
    }

    public function map($contact): array
    {
        return [
            $contact->id,
            $contact->name,
            $contact->email,
            $contact->subject,
            $contact->message,
            $contact->status,
            $contact->submitted_at?->format('Y-m-d H:i') ?? $contact->created_at?->format('Y-m-d H:i'),
        ];
    }
}
