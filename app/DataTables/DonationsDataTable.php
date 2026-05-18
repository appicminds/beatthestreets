<?php

namespace App\DataTables;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DonationsDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('donor', fn(Donation $d) => $d->is_anonymous ? 'Anonymous' : $d->donor_name)
            ->addColumn('tier_label', fn(Donation $d) => $d->tier?->label ?? '—')
            ->addColumn('actions', fn(Donation $d) => view('cms.donations.partials.actions', compact('d'))->render())
            ->editColumn('amount', fn(Donation $d) => '$' . number_format($d->amount, 2))
            ->editColumn('frequency', fn(Donation $d) => ucfirst(str_replace('_', ' ', $d->frequency)))
            ->editColumn('status', function (Donation $d) {
                $colours = [
                    'paid' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    'refunded' => 'secondary',
                ];
                $colour = $colours[$d->status] ?? 'secondary';
                return "<span class=\"badge bg-{$colour}\">" . ucfirst($d->status) . '</span>';
            })
            ->editColumn('created_at', fn(Donation $d) => $d->created_at?->format('M d, Y'))
            ->rawColumns(['actions', 'status']);
    }

    public function query(Donation $model): Builder
    {
        return $model->newQuery()
            ->with('tier:id,label')
            ->select('donations.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('donations-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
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
            Column::make('donor')->title('Donor')->orderable(false),
            Column::make('donor_email')->title('Email'),
            Column::make('tier_label')->title('Tier')->orderable(false),
            Column::make('amount')->title('Amount'),
            Column::make('frequency')->title('Frequency')->orderable(false),
            Column::make('status')->title('Status')->orderable(false),
            Column::make('created_at')->title('Date'),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Donations_' . date('YmdHis');
    }
}
