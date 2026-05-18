<?php

namespace App\DataTables;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TestimonialsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('author_info', function (Testimonial $t) {
                $html = '<div class="font-medium text-slate-900 dark:text-white">' . e($t->author) . '</div>';
                $parts = array_filter([$t->role, $t->company]);
                if ($parts) {
                    $html .= '<div class="text-xs text-slate-500 mt-0.5">' . e(implode(', ', $parts)) . '</div>';
                }
                return $html;
            })
            ->addColumn('rating_stars', function (Testimonial $t) {
                return '<span class="text-amber-500">'
                    . str_repeat('★', $t->rating)
                    . '<span class="text-slate-300">' . str_repeat('★', 5 - $t->rating) . '</span></span>';
            })
            ->addColumn('status_badge', function (Testimonial $t) {
                $badges = '';
                if ($t->featured) {
                    $badges .= '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700 mr-1">Featured</span>';
                }
                if ($t->is_active) {
                    $badges .= '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>';
                } else {
                    $badges .= '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Inactive</span>';
                }
                return $badges;
            })
            ->addColumn('actions', fn(Testimonial $t) => view('cms.pages.partials.testimonial_actions', compact('t'))->render())
            ->rawColumns(['author_info', 'rating_stars', 'status_badge', 'actions']);
    }

    public function query(Testimonial $model): Builder
    {
        return $model->newQuery()->select('testimonials.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('testimonials-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('cms.pages.index') . '?dt=testimonials')
            ->orderBy(0, 'desc')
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
            Column::computed('author_info')->title('Author')->orderable(false),
            Column::computed('rating_stars')->title('Rating')->orderable(false)->className('text-center'),
            Column::make('content')->title('Content')
                ->render("function(data){return data ? data.substring(0,80)+(data.length>80?'…':'') : '—';}"),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'Testimonials_' . date('YmdHis');
    }
}
