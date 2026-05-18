<?php

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\QueryDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class NotificationsDataTable extends DataTable
{
    public function dataTable(mixed $query): QueryDataTable
    {
        return datatables()
            ->query($query)
            ->addColumn('user', fn($row) => $row->user_name . '<br><small class="text-slate-500">' . $row->user_email . '</small>')
            ->addColumn('message', fn($row) => '<div class="max-w-xs truncate">' . e($row->message) . '</div>')
            ->addColumn('read_status', fn($row) => $row->read_at
                ? '<span class="badge badge-success">Read</span>'
                : '<span class="badge badge-warning">Unread</span>')
            ->rawColumns(['user', 'message', 'read_status']);
    }

    public function query(): Builder
    {
        return DB::table('notifications')
            ->join('users', 'users.id', '=', 'notifications.notifiable_id')
            ->select([
                'notifications.id',
                'users.name as user_name',
                'users.email as user_email',
                'notifications.type',
                'notifications.category',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(notifications.data, '$.subject')) as message"),
                'notifications.read_at',
                'notifications.created_at',
            ])
            ->where('notifications.notifiable_type', 'App\\Models\\User');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('notifications-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(7, 'desc')
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width(50),
            Column::computed('user')->title('User')->orderable(false),
            Column::make('category')->title('Category'),
            Column::computed('message')->title('Message')->orderable(false),
            Column::computed('read_status')->title('Status')->orderable(false),
            Column::make('created_at')->title('Sent At'),
        ];
    }

    protected function filename(): string
    {
        return 'Notifications_' . date('YmdHis');
    }
}
