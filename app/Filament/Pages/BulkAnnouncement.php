<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\Notification\NotificationDispatcher;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;

class BulkAnnouncement extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected string $view = 'filament.pages.bulk-announcement';

    protected static ?string $navigationLabel = 'Bulk Announcement';

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 10;

    public string $audience = 'all';
    public string $role = '';
    public string $subject = '';
    public string $body = '';
    public string $category = 'system';
    public array $channels = ['database'];

    public function getFormSchema(): array
    {
        return [
            Section::make('Audience')->schema([
                Select::make('audience')
                    ->label('Send to')
                    ->options([
                        'all' => 'All users',
                        'active' => 'Active users only',
                        'frontend_users' => 'Frontend Users (role)',
                        'by_role' => 'Specific role…',
                    ])
                    ->default('all')
                    ->reactive()
                    ->required(),

                Select::make('role')
                    ->label('Role')
                    ->options(fn() => \Spatie\Permission\Models\Role::pluck('name', 'name'))
                    ->visible(fn($get) => $get('audience') === 'by_role')
                    ->required(fn($get) => $get('audience') === 'by_role'),
            ])->columns(2),

            Section::make('Message')->schema([
                Select::make('category')
                    ->options([
                        'system' => 'System',
                        'jobs' => 'Jobs',
                        'events' => 'Events',
                        'donations' => 'Donations',
                        'assessments' => 'Assessments',
                    ])
                    ->default('system')
                    ->required(),

                TextInput::make('subject')
                    ->required()
                    ->maxLength(255),

                RichEditor::make('body')
                    ->required()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'link',
                        'bulletList',
                        'orderedList',
                    ]),
            ]),

            Section::make('Channels')->schema([
                CheckboxList::make('channels')
                    ->options([
                        'database' => 'In-app (database)',
                        'mail' => 'Email',
                        'broadcast' => 'Real-time (broadcast)',
                    ])
                    ->default(['database'])
                    ->required(),
            ]),
        ];
    }

    public function send(): void
    {
        $data = $this->form->getState();

        $query = User::query()->where('is_active', true);

        match ($data['audience']) {
            'active' => null,
            'frontend_users' => $query->role('Frontend User'),
            'by_role' => $query->role($data['role'] ?? ''),
            default => null, // 'all' — already querying active users
        };

        $channels = $data['channels'] ?? ['database'];
        $subject = $data['subject'];
        $body = $data['body'];
        $category = $data['category'];

        $query->chunk(100, function ($users) use ($channels, $subject, $body, $category) {
            foreach ($users as $user) {
                $user->notify(new \App\Notifications\BulkAnnouncementNotification(
                    subject: $subject,
                    body: $body,
                    category: $category,
                    channels: $channels,
                ));
            }
        });

        Notification::make()
            ->title('Announcement sent!')
            ->success()
            ->send();

        $this->form->fill();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('send')
                ->label('Send Announcement')
                ->action('send')
                ->color('primary'),
        ];
    }
}
