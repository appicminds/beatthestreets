<?php

namespace App\DataTables;

use App\Models\ImpactVideo;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ImpactVideosDataTable extends DataTable
{
    public function dataTable(mixed $query): DataTableAbstract
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('thumbnail_preview', function (ImpactVideo $v) {
                $thumb = $v->auto_thumbnail;
                if ($thumb) {
                    return '<img src="' . e($thumb) . '" class="w-24 h-14 object-cover rounded-lg">';
                }
                return '<div class="w-24 h-14 rounded-lg bg-slate-200 dark:bg-slate-700 flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/></svg>
                </div>';
            })
            ->addColumn('status_badge', function (ImpactVideo $v) {
                return $v->is_active
                    ? '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>'
                    : '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-500">Inactive</span>';
            })
            ->addColumn('actions', function (ImpactVideo $v) {
                return view('cms.impact.partials.actions', ['video' => $v])->render();
            })
            ->rawColumns(['thumbnail_preview', 'status_badge', 'actions']);
    }

    public function query(ImpactVideo $model): Builder
    {
        return $model->newQuery()->select('*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('impact-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('order')->title('#')->width(60),
            Column::computed('thumbnail_preview')->title('Thumbnail')->orderable(false)->searchable(false),
            Column::make('title'),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')->title('Actions')->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'impact_videos_' . date('YmdHis');
    }
}
