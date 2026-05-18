<?php

namespace App\DataTables;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PostsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('title_slug', function (Post $post) {
                $featured = $post->is_featured
                    ? ' <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-700">★</span>'
                    : '';
                $html = '<div class="font-medium text-slate-900">' . e($post->title) . $featured . '</div>';
                $html .= '<div class="text-xs text-slate-500 font-mono">' . e($post->slug) . '</div>';
                return $html;
            })
            ->addColumn('category_badge', function (Post $post) {
                if ($post->category) {
                    $color = e($post->category->color ?? '#3b82f6');
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium text-white"'
                        . ' style="background-color:' . $color . '">' . e($post->category->name) . '</span>';
                }
                return '—';
            })
            ->addColumn('status_badge', function (Post $post) {
                if ($post->is_active) {
                    return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>';
                }
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Inactive</span>';
            })
            ->addColumn('actions', fn(Post $post) => view('cms.pages.partials.post_actions', compact('post'))->render())
            ->rawColumns(['title_slug', 'category_badge', 'status_badge', 'actions']);
    }

    public function query(Post $model): Builder
    {
        return $model->newQuery()
            ->with('category:id,name,color')
            ->select('posts.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('posts-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('cms.pages.index') . '?dt=posts')
            ->orderBy(3, 'desc')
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
            Column::computed('title_slug')->title('Title')->orderable(false),
            Column::computed('category_badge')->title('Category')->orderable(false),
            Column::make('published_at')->title('Published'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'Posts_' . date('YmdHis');
    }
}
