<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('roles', fn(User $user) => $user->getRoleNames()->implode(', '))
            ->addColumn('status', fn(User $user) => $user->is_active ? 'Active' : 'Inactive')
            ->addColumn('verified', fn(User $user) => $user->email_verified_at ? 'Yes' : 'No')
            ->addColumn('actions', fn(User $user) => view('cms.users.partials.actions', compact('user'))->render())
            ->rawColumns(['actions'])
            ->filterColumn('roles', function ($query, $keyword) {
                $query->whereHas('roles', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            });
    }

    public function query(User $model): Builder
    {
        return $model->newQuery()
            ->with('roles')
            ->select('users.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('users-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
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
            Column::make('name')->title('Name'),
            Column::make('email')->title('Email'),
            Column::make('roles')->title('Role')->orderable(false),
            Column::make('status')->title('Status')->orderable(false),
            Column::make('verified')->title('Verified')->orderable(false),
            Column::make('signup_source')->title('Source'),
            Column::make('created_at')->title('Joined'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
