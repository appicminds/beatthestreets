<?php

namespace App\DataTables;

use App\Models\EventRegistration;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EventRegistrationsDataTable extends DataTable
{
    public function dataTable(mixed $query): DataTableAbstract
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('event_title', fn(EventRegistration $r) => $r->event?->title ?? '—')
            ->addColumn('status_badge', function (EventRegistration $r) {
                $map = [
                    'confirmed' => 'bg-green-100 text-green-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    'waitlisted' => 'bg-purple-100 text-purple-700',
                ];
                $cls = $map[$r->status] ?? 'bg-slate-100 text-slate-500';
                return '<span class="px-2 py-0.5 text-xs font-medium rounded-full ' . $cls . '">' . ucfirst($r->status) . '</span>';
            })
            ->addColumn('actions', function (EventRegistration $r) {
                return view('cms.events.partials.registration-actions', ['registration' => $r])->render();
            })
            ->rawColumns(['status_badge', 'actions'])
            ->filterColumn('event_title', fn($q, $k) => $q->whereHas('event', fn($eq) => $eq->where('title', 'like', "%{$k}%")));
    }

    public function query(EventRegistration $model): Builder
    {
        return $model->newQuery()->with('event')->select('event_registrations.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('registrations-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(5, 'desc')
            ->buttons([
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(50),
            Column::computed('event_title')->title('Event')->orderable(false),
            Column::make('name'),
            Column::make('email'),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::make('registered_at')->title('Registered'),
            Column::computed('actions')->title('Actions')->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'registrations_' . date('YmdHis');
    }
}
