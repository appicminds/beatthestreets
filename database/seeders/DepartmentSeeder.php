<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Engineering', 'slug' => 'engineering'],
            ['name' => 'Marketing', 'slug' => 'marketing'],
            ['name' => 'Operations', 'slug' => 'operations'],
            ['name' => 'Programs', 'slug' => 'programs'],
            ['name' => 'Administration', 'slug' => 'administration'],
        ];

        foreach ($departments as $data) {
            Department::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
