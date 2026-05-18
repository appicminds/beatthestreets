<?php

namespace App\DataTables;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TeamMembersDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('photo_preview', function (TeamMember $member) {
                if ($member->photo) {
                    return '<img src="' . e($member->photo) . '" alt="' . e($member->name) . '"'
                        . ' class="w-10 h-10 rounded-full object-cover border border-slate-200">';
                }
                return '<div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-400 text-xs font-bold">'
                    . strtoupper(substr($member->name, 0, 1)) . '</div>';
            })
            ->addColumn('status_badge', function (TeamMember $member) {
                if ($member->is_active) {
                    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">'
                        . '<span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Active</span>';
                }
                return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">'
                    . '<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Inactive</span>';
            })
            ->addColumn('actions', fn(TeamMember $member) => view('cms.team.partials.actions', compact('member'))->render())
            ->rawColumns(['photo_preview', 'status_badge', 'actions']);
    }

    public function query(TeamMember $model): Builder
    {
        return $model->newQuery()->select('team_members.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('team-table')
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
            Column::computed('photo_preview')->title('Photo')->orderable(false)->exportable(false)->printable(false)->width(60),
            Column::make('name')->title('Name'),
            Column::make('role')->title('Role'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-right'),
        ];
    }

    protected function filename(): string
    {
        return 'team_members_' . date('YmdHis');
    }
}
