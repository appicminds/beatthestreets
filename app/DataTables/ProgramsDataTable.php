<?php

namespace App\DataTables;

use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProgramsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('age_range', function (Program $program) {
                if ($program->age_min || $program->age_max) {
                    return ($program->age_min ?? '?') . '–' . ($program->age_max ?? '?') . ' yrs';
                }
                return '—';
            })
            ->addColumn('status_badge', function (Program $program) {
                if ($program->is_active) {
                    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">'
                        . '<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Active</span>';
                }
                return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">'
                    . '<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Inactive</span>';
            })
            ->addColumn('actions', fn(Program $program) => view('cms.programs.partials.actions', compact('program'))->render())
            ->rawColumns(['status_badge', 'actions'])
            ->filterColumn('age_range', fn($q, $k) => null); // computed, not filterable
    }

    public function query(Program $model): Builder
    {
        $query = $model->newQuery()->select('programs.*');

        if ($category = request('category')) {
            $query->where('category', 'like', "%{$category}%");
        }
        if (request()->filled('is_active')) {
            $query->where('is_active', filter_var(request('is_active'), FILTER_VALIDATE_BOOL));
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('programs-table')
            ->columns($this->getColumns())
            ->minifiedAjax(request()->fullUrl())
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
            ->parameters(['autoWidth' => false])
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('order')->title('#')->width(50),
            Column::make('title')->title('Title'),
            Column::make('category')->title('Category'),
            Column::make('duration')->title('Duration'),
            Column::computed('age_range')->title('Age Range')->orderable(false)->exportable(false)->printable(false),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'Programs_' . date('YmdHis');
    }
}
