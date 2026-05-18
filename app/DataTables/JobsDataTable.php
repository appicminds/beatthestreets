<?php

namespace App\DataTables;

use App\Models\Job;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class JobsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('type_badge', function (Job $job) {
                $colors = [
                    'full-time' => 'bg-blue-100 text-blue-700',
                    'internship' => 'bg-purple-100 text-purple-700',
                    'contract' => 'bg-amber-100 text-amber-700',
                    'part-time' => 'bg-slate-100 text-slate-700',
                ];
                $color = $colors[$job->type] ?? 'bg-slate-100 text-slate-600';
                $label = ucfirst(str_replace('-', ' ', $job->type));
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ' . $color . '">' . e($label) . '</span>';
            })
            ->addColumn('department_name', fn(Job $job) => e($job->department?->name ?? '—'))
            ->addColumn('location_label', function (Job $job) {
                $map = ['onsite' => 'Onsite', 'remote' => 'Remote', 'hybrid' => 'Hybrid', 'wfh' => 'WFH'];
                return e($map[$job->location] ?? ($job->location ?? '—'));
            })
            ->addColumn('apps', function (Job $job) {
                $url = route('cms.jobs.applications') . '?job_id=' . $job->id;
                return '<a href="' . e($url) . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-brand-100 hover:text-brand-700 transition">' . $job->applications_count . '</a>';
            })
            ->addColumn('status_badge', function (Job $job) {
                return $job->is_active
                    ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700"><span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Active</span>'
                    : '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500"><span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span> Inactive</span>';
            })
            ->addColumn('actions', fn(Job $job) => view('cms.jobs.partials.actions', compact('job'))->render())
            ->rawColumns(['type_badge', 'apps', 'status_badge', 'actions']);
    }

    public function query(Job $model): Builder
    {
        $query = $model->newQuery()
            ->with('department:id,name')
            ->withCount('applications')
            ->select('jobs.*');

        if ($type = request('type')) {
            $query->where('type', $type);
        }
        if ($dept = request('department')) {
            $query->where('department_id', $dept);
        }
        if (request()->filled('is_active')) {
            $query->where('is_active', filter_var(request('is_active'), FILTER_VALIDATE_BOOL));
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('jobs-table')
            ->columns($this->getColumns())
            ->minifiedAjax(request()->fullUrl())
            ->orderBy(0, 'desc')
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
            Column::make('title')->title('Title'),
            Column::computed('type_badge')->title('Type')->orderable(false),
            Column::computed('department_name')->title('Department')->orderable(false),
            Column::computed('location_label')->title('Location')->orderable(false),
            Column::computed('apps')->title('Apps')->orderable(false)->width(60)->className('text-center'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)
                ->width(130)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'Jobs_' . date('YmdHis');
    }
}
