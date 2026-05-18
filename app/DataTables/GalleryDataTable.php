<?php

namespace App\DataTables;

use App\Models\GalleryImage;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class GalleryDataTable extends DataTable
{
    public function dataTable(mixed $query): DataTableAbstract
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('image_preview', function (GalleryImage $g) {
                return '<img src="' . e($g->image) . '" class="w-20 h-14 object-cover rounded-lg">';
            })
            ->addColumn('event_name', fn(GalleryImage $g) => $g->event?->title ?? '—')
            ->addColumn('status_badge', function (GalleryImage $g) {
                return $g->is_active
                    ? '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>'
                    : '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-500">Inactive</span>';
            })
            ->addColumn('actions', function (GalleryImage $g) {
                return view('cms.gallery.partials.actions', ['image' => $g])->render();
            })
            ->rawColumns(['image_preview', 'status_badge', 'actions']);
    }

    public function query(GalleryImage $model): Builder
    {
        return $model->newQuery()->with('event')->select('gallery_images.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('gallery-table')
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
            Column::computed('image_preview')->title('Image')->orderable(false)->searchable(false),
            Column::make('title')->title('Title'),
            Column::computed('event_name')->title('Event')->orderable(false)->searchable(false),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')->title('Actions')->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'gallery_' . date('YmdHis');
    }
}
