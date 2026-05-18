<?php

namespace App\Exports;

use App\Models\EventRegistration;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventRegistrationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = EventRegistration::with(['user', 'event'])->orderBy('created_at', 'desc');

        if (!empty($this->filters['event_id'])) {
            $q->where('event_id', $this->filters['event_id']);
        }

        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Attendee Name', 'Attendee Email', 'Event', 'Status', 'Waitlisted', 'Registered At'];
    }

    public function map($reg): array
    {
        return [
            $reg->id,
            $reg->user?->name,
            $reg->user?->email,
            $reg->event?->title,
            $reg->status,
            $reg->is_waitlisted ? 'Yes' : 'No',
            $reg->created_at?->format('Y-m-d H:i'),
        ];
    }
}
