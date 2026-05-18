<?php

namespace App\Exports;

use App\Models\AssessmentDeck;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssessmentDecksExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        return AssessmentDeck::withCount(['slides', 'attempts'])->orderBy('title');
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Type', 'Quick Mode', 'Slides', 'Attempts', 'Status', 'Created'];
    }

    public function map($deck): array
    {
        return [
            $deck->id,
            $deck->title,
            $deck->type,
            $deck->is_quick_mode ? 'Yes' : 'No',
            $deck->slides_count,
            $deck->attempts_count,
            $deck->is_active ? 'Active' : 'Inactive',
            $deck->created_at?->format('Y-m-d'),
        ];
    }
}
