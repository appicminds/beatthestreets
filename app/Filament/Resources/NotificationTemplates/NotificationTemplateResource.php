<?php

namespace App\Filament\Resources\NotificationTemplates;

use App\Filament\Resources\NotificationTemplates\Pages\CreateNotificationTemplate;
use App\Filament\Resources\NotificationTemplates\Pages\EditNotificationTemplate;
use App\Filament\Resources\NotificationTemplates\Pages\ListNotificationTemplates;
use App\Models\NotificationTemplate;
use BackedEnum;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class NotificationTemplateResource extends Resource
{
    protected static ?string $model = NotificationTemplate::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bell';

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Template Details')->schema([
                TextInput::make('key')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->alphaDash()
                    ->maxLength(255)
                    ->helperText('Unique identifier used in code, e.g. welcome_notification'),

                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('subject')
                    ->nullable()
                    ->maxLength(255)
                    ->helperText('Used as the email subject line'),

                Toggle::make('is_active')
                    ->default(true),
            ])->columns(2),

            Section::make('Body')->schema([
                RichEditor::make('body_html')
                    ->required()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike',
                        'link',
                        'bulletList',
                        'orderedList',
                        'h2',
                        'h3',
                        'blockquote',
                    ])
                    ->helperText('Use {{variable_name}} syntax for placeholders'),

                Textarea::make('body_text')
                    ->nullable()
                    ->rows(5)
                    ->helperText('Plain-text fallback. Use {{variable_name}} syntax'),
            ]),

            Section::make('Available Variables')->schema([
                KeyValue::make('variables')
                    ->nullable()
                    ->keyLabel('Variable Name')
                    ->valueLabel('Description')
                    ->helperText('Document the variables this template accepts'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject')
                    ->searchable()
                    ->placeholder('—'),

                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('export_xlsx')
                        ->label('Export Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $export = new class ($records) implements FromCollection, WithHeadings {
                                public function __construct(private Collection $records)
                                {}
                                public function headings(): array
                                {
                                    return ['ID', 'Key', 'Name', 'Subject', 'Status', 'Updated'];
                                }
                                public function collection()
                                {
                                    return $this->records->map(fn($t) => [
                                        $t->id,
                                        $t->key,
                                        $t->name,
                                        $t->subject ?? '',
                                        $t->is_active ? 'Active' : 'Inactive',
                                        $t->updated_at?->format('Y-m-d H:i'),
                                    ]);
                                }
                            };
                            return Excel::download($export, 'notification_templates_' . now()->format('Ymd_His') . '.xlsx');
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNotificationTemplates::route('/'),
            'create' => CreateNotificationTemplate::route('/create'),
            'edit' => EditNotificationTemplate::route('/{record}/edit'),
        ];
    }
}
