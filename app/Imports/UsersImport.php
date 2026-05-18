<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            User::updateOrCreate(
                ['email' => strtolower(trim($row['email']))],
                [
                    'name' => $row['name'],
                    'password' => Hash::make($row['password'] ?? Str::random(12)),
                    'signup_source' => $row['signup_source'] ?? 'import',
                    'is_active' => strtolower($row['status'] ?? 'active') === 'active',
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.email' => ['required', 'email', 'max:255'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            '*.name.required' => 'Name is required on row :attribute.',
            '*.email.required' => 'Email is required on row :attribute.',
            '*.email.email' => 'Email is not valid on row :attribute.',
        ];
    }
}
