<?php

namespace App\DataTables;

use App\Models\DonationTier;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DonationTiersDataTable extends DataTable
{
    public function dataTable(mixed $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('actions', fn(DonationTier $tier) => view('cms.donations.partials.tier-actions', compact('tier'))->render())
            ->editColumn('amount', fn(DonationTier $tier) => '$' . number_format($tier->amount, 2))
            ->editColumn('is_active', function (DonationTier $tier) {
                $colour = $tier->is_active ? 'success' : 'secondary';
                $label = $tier->is_active ? 'Active' : 'Inactive';
                return "<span class=\"badge bg-{$colour}\">{$label}</span>";
            })
            ->editColumn('frequency_supported', fn(DonationTier $tier) => implode(', ', $tier->frequency_supported ?? []))
            ->rawColumns(['actions', 'is_active']);
    }

    public function query(DonationTier $model): Builder
    {
        return $model->newQuery()->select('donation_tiers.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('donation-tiers-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(4)
            ->selectStyleSingle()
            ->buttons([
                Button::make(['text' => 'Reload', 'action' => 'function(e,dt){dt.ajax.reload();}']),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width(60),
            Column::make('label')->title('Label'),
            Column::make('amount')->title('Amount'),
            Column::make('description')->title('Description')->orderable(false),
            Column::make('order')->title('Order')->width(80),
            Column::make('is_active')->title('Status')->orderable(false),
            Column::make('frequency_supported')->title('Frequencies')->orderable(false),
            Column::computed('actions')->title('Actions')
                ->exportable(false)->printable(false)->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'DonationTiers_' . date('YmdHis');
    }
}
