<?php

namespace App\DataTables;

use App\Models\AssessmentAttempt;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AssessmentAttemptsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('user_name', fn(AssessmentAttempt $attempt) => $attempt->user?->name ?? 'Guest')
            ->addColumn('deck_name', fn(AssessmentAttempt $attempt) => $attempt->deck?->name ?? '—')
            ->rawColumns([]);
    }

    public function query(AssessmentAttempt $model): Builder
    {
        return $model->newQuery()
            ->with(['user', 'deck'])
            ->select('assessment_attempts.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('attempts-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'desc')
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width(60),
            Column::make('public_id')->title('Public ID'),
            Column::make('user_name')->title('User')->orderable(false),
            Column::make('deck_name')->title('Deck')->orderable(false),
            Column::make('status')->title('Status'),
            Column::make('answered_slides')->title('Answered'),
            Column::make('total_time_ms')->title('Time (ms)'),
            Column::make('completed_at')->title('Completed'),
            Column::make('created_at')->title('Started'),
        ];
    }

    protected function filename(): string
    {
        return 'AssessmentAttempts_' . date('YmdHis');
    }
}
