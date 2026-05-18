<?php

namespace App\DataTables;

use App\Models\NotificationTemplate;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class NotificationTemplatesDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('status', fn(NotificationTemplate $t) => $t->is_active
                ? '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Active</span>'
                : '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-400">Inactive</span>')
            ->addColumn('variables_list', function (NotificationTemplate $t) {
                $vars = $t->variables ?? [];
                if (empty($vars)) {
                    return '<span class="text-slate-400 text-xs italic">none</span>';
                }
                $badges = array_map(fn($v) => '<code class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-1 py-0.5 rounded">{{' . $v . '}}</code>', array_slice($vars, 0, 3));
                $more = count($vars) > 3 ? ' <span class="text-xs text-slate-400">+' . (count($vars) - 3) . ' more</span>' : '';
                return implode(' ', $badges) . $more;
            })
            ->addColumn('actions', fn(NotificationTemplate $t) => view('cms.notifications.templates.partials.actions', ['template' => $t])->render())
            ->rawColumns(['status', 'variables_list', 'actions']);
    }

    public function query(NotificationTemplate $model): Builder
    {
        return $model->newQuery()->select(['id', 'key', 'name', 'subject', 'variables', 'is_active', 'updated_at']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('templates-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'desc')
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
            Column::make('key')->title('Key'),
            Column::make('name')->title('Name'),
            Column::make('subject')->title('Subject'),
            Column::computed('variables_list')->title('Variables')->orderable(false)->searchable(false),
            Column::computed('status')->title('Status')->orderable(false)->searchable(false)->width(90),
            Column::make('updated_at')->title('Last Updated')->width(150),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->searchable(false)->width(140),
        ];
    }

    protected function filename(): string
    {
        return 'NotificationTemplates_' . date('YmdHis');
    }
}
