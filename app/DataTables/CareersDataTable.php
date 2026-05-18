<?php

namespace App\DataTables;

use App\Models\Career;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CareersDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('image_thumb', function (Career $career) {
                if (!$career->image) {
                    return '<span class="text-slate-400 text-xs">—</span>';
                }
                $url = asset('storage/' . $career->image);
                return '<img src="' . e($url) . '" class="h-8 w-12 rounded object-cover">';
            })
            ->addColumn('education_badge', function (Career $career) {
                $label = str_replace('_', ' ', ucfirst($career->education_level ?? '—'));
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300">' . e($label) . '</span>';
            })
            ->addColumn('onet_tag', fn(Career $career) => $career->onet_code
                ? '<code class="text-xs text-slate-500">' . e($career->onet_code) . '</code>'
                : '<span class="text-slate-400 text-xs">—</span>')
            ->addColumn('status_badge', function (Career $career) {
                return $career->is_active
                    ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700"><span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Active</span>'
                    : '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500"><span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span> Inactive</span>';
            })
            ->addColumn('actions', fn(Career $career) => view('cms.careers.partials.actions', compact('career'))->render())
            ->rawColumns(['image_thumb', 'education_badge', 'onet_tag', 'status_badge', 'actions']);
    }

    public function query(Career $model): Builder
    {
        $query = $model->newQuery()->select('careers.*');

        // Only apply the form's "search" GET param when it is a plain string,
        // never when DataTables sends its own search[value] array.
        $search = request()->query('search');
        if (is_string($search) && $search !== '') {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        if ($edu = request()->query('education_level')) {
            $query->where('education_level', $edu);
        }

        if (request()->filled('is_active') && is_string(request()->query('is_active'))) {
            $query->where('is_active', filter_var(request()->query('is_active'), FILTER_VALIDATE_BOOL));
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('careers-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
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
            Column::make('id')->title('ID')->width(60),
            Column::computed('image_thumb')->title('Image')->orderable(false)->searchable(false)->width(80),
            Column::make('name')->title('Name'),
            Column::computed('education_badge')->title('Education')->orderable(false)->searchable(false),
            Column::computed('onet_tag')->title('O*NET Code')->orderable(false)->searchable(false),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')->title('')->orderable(false)->searchable(false)->width(100)->addClass('text-right'),
        ];
    }
}
