<?php

namespace App\Filament\Resources\Users\Tables;

use App\Exports\UsersExport;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->badge(),
                IconColumn::make('is_active')
                    ->boolean(),
                IconColumn::make('email_verified_at')
                    ->boolean()
                    ->label('Verified'),
                TextColumn::make('signup_source')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active'),
                SelectFilter::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->options(Role::pluck('name', 'id')),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('export_xlsx')
                        ->label('Export Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records): BinaryFileResponse {
                            $ids = $records->pluck('id')->toArray();
                            return Excel::download(
                                new UsersExport([], $ids),
                                'users_selected_' . now()->format('Ymd_His') . '.xlsx'
                            );
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('export_csv')
                        ->label('Export CSV')
                        ->icon('heroicon-o-document-text')
                        ->action(function (Collection $records): BinaryFileResponse {
                            $ids = $records->pluck('id')->toArray();
                            return Excel::download(
                                new UsersExport([], $ids),
                                'users_selected_' . now()->format('Ymd_His') . '.csv',
                                \Maatwebsite\Excel\Excel::CSV
                            );
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
