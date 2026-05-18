<?php

namespace App\Exports;

use App\Models\Service;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ServicesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        return Service::orderBy('order')->orderBy('name');
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Slug', 'Description', 'Status', 'Order', 'Created'];
    }

    public function map($service): array
    {
        return [
            $service->id,
            $service->name,
            $service->slug,
            $service->description,
            $service->is_active ? 'Active' : 'Inactive',
            $service->order,
            $service->created_at?->format('Y-m-d'),
        ];
    }
}
