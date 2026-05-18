<?php

namespace App\DataTables;

use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PagesDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('title_slug', function (Page $page) {
                $html = '<div class="font-medium text-slate-900">' . e($page->title) . '</div>';
                $html .= '<div class="text-xs text-slate-500 font-mono">/' . e($page->slug) . '</div>';
                return $html;
            })
            ->addColumn('type_badge', function (Page $page) {
                return '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700 capitalize">'
                    . e($page->type) . '</span>';
            })
            ->addColumn('sections', fn(Page $page) => $page->all_sections_count . ' section' . ($page->all_sections_count !== 1 ? 's' : ''))
            ->addColumn('status_badge', function (Page $page) {
                if ($page->is_active) {
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>';
                }
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Inactive</span>';
            })
            ->addColumn('actions', fn(Page $page) => view('cms.pages.partials.page_actions', compact('page'))->render())
            ->rawColumns(['title_slug', 'type_badge', 'status_badge', 'actions']);
    }

    public function query(Page $model): Builder
    {
        return $model->newQuery()
            ->withCount('allSections')
            ->select('pages.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('pages-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('cms.pages.index') . '?dt=pages')
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
            ->parameters(['autoWidth' => false])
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
            Column::computed('title_slug')->title('Title / Slug')->orderable(false),
            Column::computed('type_badge')->title('Type')->orderable(false),
            Column::computed('sections')->title('Sections')->orderable(false),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'Pages_' . date('YmdHis');
    }
}
