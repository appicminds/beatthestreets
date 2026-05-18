<?php

namespace App\DataTables;

use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PostCategoriesDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('color_name', function (PostCategory $cat) {
                $color = e($cat->color ?? '#3b82f6');
                $html = '<div class="flex items-center gap-2">';
                $html .= '<span class="inline-block w-4 h-4 rounded-full shrink-0" style="background-color:' . $color . '"></span>';
                $html .= '<div><div class="font-medium text-slate-900 dark:text-white">' . e($cat->name) . '</div>';
                $html .= '<div class="text-xs text-slate-500 font-mono">' . e($cat->slug) . '</div></div></div>';
                return $html;
            })
            ->addColumn('status_badge', function (PostCategory $cat) {
                if ($cat->is_active) {
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>';
                }
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Inactive</span>';
            })
            ->addColumn('posts_count', fn(PostCategory $cat) => $cat->posts_count ?? 0)
            ->addColumn('actions', fn(PostCategory $cat) => view('cms.pages.partials.category_actions', compact('cat'))->render())
            ->rawColumns(['color_name', 'status_badge', 'actions']);
    }

    public function query(PostCategory $model): Builder
    {
        return $model->newQuery()->select('post_categories.*')->withCount('posts');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('cms.pages.index') . '?dt=categories')
            ->orderBy(3, 'asc')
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
            Column::computed('color_name')->title('Name / Slug')->orderable(false),
            Column::make('description')->title('Description')
                ->render("function(data){return data ? data.substring(0,60)+(data.length>60?'…':'') : '—';}"),
            Column::make('order')->title('Order')->width(80),
            Column::computed('posts_count')->title('Posts')->width(80)->className('text-center'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'PostCategories_' . date('YmdHis');
    }
}
