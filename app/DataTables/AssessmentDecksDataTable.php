<?php

namespace App\DataTables;

use App\Models\AssessmentDeck;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AssessmentDecksDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('slides_count', fn(AssessmentDeck $deck) => $deck->slides_count)
            ->addColumn('status', fn(AssessmentDeck $deck) => $deck->is_active ? 'Active' : 'Inactive')
            ->addColumn('actions', fn(AssessmentDeck $deck) => view('cms.assessments.partials.deck-actions', compact('deck'))->render())
            ->rawColumns(['actions']);
    }

    public function query(AssessmentDeck $model): Builder
    {
        return $model->newQuery()->withCount('slides')->select('assessment_decks.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('decks-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width(60),
            Column::make('name')->title('Name'),
            Column::make('slug')->title('Slug'),
            Column::make('type')->title('Type'),
            Column::make('slides_count')->title('Slides')->orderable(false),
            Column::make('estimated_minutes')->title('Est. Min'),
            Column::make('status')->title('Status')->orderable(false),
            Column::make('order')->title('Order'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->width(150),
        ];
    }

    protected function filename(): string
    {
        return 'AssessmentDecks_' . date('YmdHis');
    }
}
