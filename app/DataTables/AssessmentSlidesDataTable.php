<?php

namespace App\DataTables;

use App\Models\AssessmentSlide;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AssessmentSlidesDataTable extends DataTable
{
    public function __construct(private int $deckId = 0)
    {
    }

    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('status', fn(AssessmentSlide $slide) => $slide->is_active ? 'Active' : 'Inactive')
            ->addColumn('actions', fn(AssessmentSlide $slide) => view('cms.assessments.partials.slide-actions', compact('slide'))->render())
            ->rawColumns(['actions']);
    }

    public function query(AssessmentSlide $model): Builder
    {
        return $model->newQuery()
            ->when($this->deckId, fn($q) => $q->where('deck_id', $this->deckId))
            ->select('assessment_slides.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('slides-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(7) // order column
            ->selectStyleSingle()
            ->buttons([
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width(60),
            Column::make('card_type')->title('Type'),
            Column::make('prompt')->title('Prompt'),
            Column::make('time_limit_seconds')->title('Time Limit (s)'),
            Column::make('auto_advance')->title('Auto'),
            Column::make('status')->title('Status')->orderable(false),
            Column::make('order')->title('Order'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'AssessmentSlides_' . date('YmdHis');
    }
}
