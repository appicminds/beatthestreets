<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = [], private array $ids = [])
    {
    }

    public function query()
    {
        $q = User::with('roles')->orderBy('id');

        if (!empty($this->ids)) {
            $q->whereIn('id', $this->ids);
        }

        if (!empty($this->filters['search'])) {
            $q->where(fn($q) => $q
                ->where('name', 'like', "%{$this->filters['search']}%")
                ->orWhere('email', 'like', "%{$this->filters['search']}%"));
        }

        if (!empty($this->filters['status'])) {
            $q->where('is_active', $this->filters['status'] === 'active');
        }

        return $q;
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Role', 'Status', 'Email Verified', 'Signup Source', 'Joined'];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->getRoleNames()->implode(', '),
            $user->is_active ? 'Active' : 'Inactive',
            $user->email_verified_at ? 'Yes' : 'No',
            $user->signup_source,
            $user->created_at?->format('Y-m-d H:i'),
        ];
    }
}
