<?php

namespace App\DataTables;

use App\Models\ContactSubmission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ContactsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('from', function (ContactSubmission $c) {
                $html = '<div class="font-semibold text-slate-900">' . e($c->name) . '</div>';
                $html .= '<div class="text-xs text-slate-500">' . e($c->email) . '</div>';
                return $html;
            })
            ->addColumn('message_preview', function (ContactSubmission $c) {
                return '<div class="text-slate-600 text-xs max-w-xs line-clamp-2">'
                    . e(Str::limit($c->message, 120)) . '</div>';
            })
            ->addColumn('status_badge', function (ContactSubmission $c) {
                $colors = [
                    'new' => 'bg-blue-100 text-blue-700',
                    'read' => 'bg-slate-100 text-slate-600',
                    'replied' => 'bg-green-100 text-green-700',
                    'archived' => 'bg-amber-100 text-amber-700',
                ];
                $color = $colors[$c->status] ?? 'bg-slate-100 text-slate-600';
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold '
                    . $color . '">' . ucfirst($c->status) . '</span>';
            })
            ->addColumn('actions', fn(ContactSubmission $c) => view('cms.contacts.partials.actions', ['contact' => $c])->render())
            ->rawColumns(['from', 'message_preview', 'status_badge', 'actions'])
            ->filterColumn('from', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            });
    }

    public function query(ContactSubmission $model): Builder
    {
        $query = $model->newQuery()->select('contact_submissions.*');

        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($from = request('from')) {
            $query->where('submitted_at', '>=', $from);
        }
        if ($to = request('to')) {
            $query->where('submitted_at', '<=', $to . ' 23:59:59');
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('contacts-table')
            ->columns($this->getColumns())
            ->minifiedAjax(request()->fullUrl())
            ->orderBy(4, 'desc')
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
            Column::make('id')->title('ID')->width(60),
            Column::computed('from')->title('From')->orderable(false),
            Column::make('subject')->title('Subject'),
            Column::computed('message_preview')->title('Message')->orderable(false)->exportable(false),
            Column::make('submitted_at')->title('Received'),
            Column::computed('status_badge')->title('Status')->orderable(false)->className('text-center'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)->className('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Contacts_' . date('YmdHis');
    }
}
