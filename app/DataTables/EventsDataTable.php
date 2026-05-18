<?php

namespace App\DataTables;

use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EventsDataTable extends DataTable
{
    public function dataTable(mixed $query): DataTableAbstract
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('image_preview', function (Event $event) {
                if ($event->image) {
                    return '<img src="' . e($event->image) . '" class="w-16 h-10 object-cover rounded-lg">';
                }
                return '<div class="w-16 h-10 rounded-lg bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-400 text-xs">No img</div>';
            })
            ->addColumn('category_name', fn(Event $e) => $e->category?->name ?? '—')
            ->addColumn('date_range', function (Event $event) {
                $start = $event->start_date?->format('M j, Y');
                $end = $event->end_date?->format('M j, Y');
                return $end && $end !== $start ? "{$start} – {$end}" : ($start ?? '—');
            })
            ->addColumn('reg_count', function (Event $event) {
                $count = $event->registrations()->count();
                $cap = $event->capacity ? "/{$event->capacity}" : '';
                return "<span class='font-mono'>{$count}{$cap}</span>";
            })
            ->addColumn('status_badge', function (Event $event) {
                if ($event->is_cancelled) {
                    return '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-700">Cancelled</span>';
                }
                if (!$event->is_active) {
                    return '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-500">Inactive</span>';
                }
                if ($event->start_date->isFuture()) {
                    return '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Upcoming</span>';
                }
                return '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">Past</span>';
            })
            ->addColumn('actions', function (Event $event) {
                return view('cms.events.partials.actions', ['event' => $event])->render();
            })
            ->rawColumns(['image_preview', 'reg_count', 'status_badge', 'actions'])
            ->orderColumn('start_date', 'start_date $1');
    }

    public function query(Event $model): Builder
    {
        return $model->newQuery()
            ->with('category')
            ->withCount('registrations')
            ->select('events.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('events-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(4, 'asc')
            ->buttons([
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(50),
            Column::computed('image_preview')->title('Image')->orderable(false)->searchable(false),
            Column::make('title'),
            Column::computed('category_name')->title('Category')->orderable(false)->searchable(false),
            Column::make('start_date')->title('Date'),
            Column::computed('date_range')->title('Date Range')->orderable(false)->searchable(false),
            Column::computed('reg_count')->title('Registrations')->orderable(false)->searchable(false),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')->title('Actions')->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'events_' . date('YmdHis');
    }
}
