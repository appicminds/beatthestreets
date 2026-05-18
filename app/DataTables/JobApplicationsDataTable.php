<?php

namespace App\DataTables;

use App\Models\JobApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class JobApplicationsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('applicant', function (JobApplication $app) {
                $html = '<div class="font-medium text-slate-900">' . e($app->name) . '</div>';
                $html .= '<div class="text-xs text-slate-400">' . e($app->email) . '</div>';
                if ($app->phone) {
                    $html .= '<div class="text-xs text-slate-400">' . e($app->phone) . '</div>';
                }
                return $html;
            })
            ->addColumn('job_title', fn(JobApplication $app) => e($app->job?->title ?? '—'))
            ->addColumn('files', function (JobApplication $app) {
                $html = '<div class="flex items-center gap-2">';
                if ($app->resume_url) {
                    $html .= '<a href="' . e(Storage::url($app->resume_url)) . '" target="_blank"'
                        . ' class="inline-flex items-center px-2 py-0.5 text-xs rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">Resume</a>';
                }
                if ($app->portfolio_url) {
                    $html .= '<a href="' . e($app->portfolio_url) . '" target="_blank" rel="noopener noreferrer"'
                        . ' class="inline-flex items-center px-2 py-0.5 text-xs rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 transition">Portfolio</a>';
                }
                $html .= '</div>';
                return $html;
            })
            ->addColumn('status_badge', function (JobApplication $app) {
                $colors = [
                    'pending' => 'bg-slate-100 text-slate-600',
                    'reviewed' => 'bg-blue-100 text-blue-700',
                    'shortlisted' => 'bg-yellow-100 text-yellow-700',
                    'interviewed' => 'bg-purple-100 text-purple-700',
                    'accepted' => 'bg-green-100 text-green-700',
                    'rejected' => 'bg-red-100 text-red-700',
                ];
                $color = $colors[$app->status] ?? 'bg-slate-100 text-slate-600';
                return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ' . $color . '">' . ucfirst($app->status) . '</span>';
            })
            ->addColumn('update_status', fn(JobApplication $app) => view('cms.jobs.partials.status_update', compact('app'))->render())
            ->rawColumns(['applicant', 'files', 'status_badge', 'update_status'])
            ->filterColumn('applicant', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('job_title', function ($query, $keyword) {
                $query->whereHas('job', fn($q) => $q->where('title', 'like', "%{$keyword}%"));
            });
    }

    public function query(JobApplication $model): Builder
    {
        $query = $model->newQuery()
            ->with('job:id,title')
            ->select('job_applications.*');

        if ($jobId = request('job_id')) {
            $query->where('job_id', $jobId);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('applications-table')
            ->columns($this->getColumns())
            ->minifiedAjax(request()->fullUrl())
            ->orderBy(4, 'desc')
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
            Column::computed('applicant')->title('Applicant')->orderable(false),
            Column::computed('job_title')->title('Job')->orderable(false),
            Column::computed('files')->title('Files')->orderable(false)->exportable(false)->printable(false),
            Column::make('created_at')->title('Applied'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('update_status')->title('Update Status')
                ->exportable(false)->printable(false)->orderable(false)
                ->className('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'JobApplications_' . date('YmdHis');
    }
}
