<?php

namespace App\Exports;

use App\Models\AssessmentSlide;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssessmentSlidesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private ?int $deckId = null)
    {
    }

    public function query()
    {
        $q = AssessmentSlide::with('deck')->orderBy('deck_id')->orderBy('slide_order');

        if ($this->deckId) {
            $q->where('deck_id', $this->deckId);
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Deck', 'Title', 'Card Type', 'Order', 'Status', 'Created'];
    }

    public function map($slide): array
    {
        return [
            $slide->id,
            $slide->deck?->title,
            $slide->title,
            $slide->card_type,
            $slide->slide_order,
            $slide->is_active ? 'Active' : 'Inactive',
            $slide->created_at?->format('Y-m-d'),
        ];
    }
}
