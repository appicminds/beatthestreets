<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NotificationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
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
            ->where('notifications.notifiable_type', 'App\\Models\\User')
            ->orderBy('notifications.created_at', 'desc');
    }

    public function headings(): array
    {
        return ['ID', 'User', 'Email', 'Type', 'Category', 'Message', 'Read At', 'Sent At'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->user_name,
            $row->user_email,
            class_basename($row->type),
            $row->category,
            $row->message,
            $row->read_at,
            $row->created_at,
        ];
    }
}
