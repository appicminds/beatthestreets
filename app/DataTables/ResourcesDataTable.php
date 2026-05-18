<?php

namespace App\DataTables;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ResourcesDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('thumbnail_preview', function (Resource $resource) {
                if ($resource->thumbnail) {
                    return '<img src="' . e($resource->thumbnail) . '" alt="' . e($resource->title) . '"'
                        . ' class="w-12 h-10 rounded-lg object-cover border border-slate-200">';
                }
                return '<div class="w-12 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center">'
                    . '<svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">'
                    . '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>';
            })
            ->addColumn('type_badge', function (Resource $resource) {
                $colors = [
                    'pdf' => 'bg-red-100 text-red-700',
                    'video' => 'bg-purple-100 text-purple-700',
                    'link' => 'bg-blue-100 text-blue-700',
                    'document' => 'bg-yellow-100 text-yellow-700',
                ];
                $cls = $colors[$resource->type] ?? 'bg-slate-100 text-slate-600';
                return '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium ' . $cls . '">' . e(strtoupper($resource->type)) . '</span>';
            })
            ->addColumn('status_badge', function (Resource $resource) {
                if ($resource->is_active) {
                    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">'
                        . '<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Active</span>';
                }
                return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">'
                    . '<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Inactive</span>';
            })
            ->addColumn('actions', fn(Resource $resource) => view('cms.resources.partials.actions', compact('resource'))->render())
            ->rawColumns(['thumbnail_preview', 'type_badge', 'status_badge', 'actions']);
    }

    public function query(Resource $model): Builder
    {
        return $model->newQuery()->select('resources.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('resources-table')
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
            Column::computed('thumbnail_preview')->title('Thumbnail')->orderable(false)->exportable(false)->printable(false)->width(70),
            Column::make('title')->title('Title'),
            Column::computed('type_badge')->title('Type')->orderable(false)->className('text-center'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'resources_' . date('YmdHis');
    }
}
