<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EventsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [])
    {
    }

    public function query()
    {
        $q = Event::with('category')->withCount('registrations')->orderBy('start_date', 'desc');

        if (!empty($this->filters['search'])) {
            $q->where('title', 'like', "%{$this->filters['search']}%");
        }

        if (!empty($this->filters['status'])) {
            match ($this->filters['status']) {
                'upcoming' => $q->where('start_date', '>', now()),
                'past' => $q->where('start_date', '<', now()),
                'cancelled' => $q->where('is_cancelled', true),
                default => null,
            };
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Category', 'Location', 'Start Date', 'End Date', 'Capacity', 'Registrations', 'Paid', 'Status', 'Created'];
    }

    public function map($event): array
    {
        return [
            $event->id,
            $event->title,
            $event->category?->name,
            $event->location,
            $event->start_date?->format('Y-m-d H:i'),
            $event->end_date?->format('Y-m-d H:i'),
            $event->capacity,
            $event->registrations_count,
            $event->is_paid ? 'Yes' : 'No',
            $event->is_cancelled ? 'Cancelled' : ($event->is_active ? 'Active' : 'Draft'),
            $event->created_at?->format('Y-m-d'),
        ];
    }
}
