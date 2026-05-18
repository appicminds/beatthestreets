<?php

namespace App\DataTables;

use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ServicesDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('image_preview', function (Service $service) {
                if ($service->image) {
                    return '<img src="' . e($service->image) . '" alt="' . e($service->name) . '"'
                        . ' class="w-12 h-10 rounded-lg object-cover border border-slate-200">';
                }
                return '<div class="w-12 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center">'
                    . '<svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">'
                    . '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>';
            })
            ->addColumn('status_badge', function (Service $service) {
                if ($service->is_active) {
                    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">'
                        . '<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Active</span>';
                }
                return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">'
                    . '<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Inactive</span>';
            })
            ->addColumn('actions', fn(Service $service) => view('cms.services.partials.actions', compact('service'))->render())
            ->rawColumns(['image_preview', 'status_badge', 'actions']);
    }

    public function query(Service $model): Builder
    {
        return $model->newQuery()->select('services.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('services-table')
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
            Column::computed('image_preview')->title('Image')->orderable(false)->exportable(false)->printable(false)->width(70),
            Column::make('name')->title('Name'),
            Column::make('slug')->title('Slug'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'services_' . date('YmdHis');
    }
}
