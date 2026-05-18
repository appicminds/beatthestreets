<?php

namespace App\Services\Program;

use App\Filters\ProgramFilter;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProgramService
{
    public function paginate(Request $request): LengthAwarePaginator
    {
        return (new ProgramFilter($request))
            ->apply(Program::query()->orderBy('order')->orderBy('title'))
            ->paginate($request->query('per_page', 15));
    }

    public function findBySlug(string $slug): Program
    {
        return Program::where('slug', $slug)
            ->where('is_active', true)
            ->with(['sections' => fn($q) => $q->where('is_active', true)->orderBy('order')])
            ->firstOrFail();
    }

    public function store(array $data): Program
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        return Program::create($data);
    }

    public function update(Program $program, array $data): Program
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $program->update($data);
        return $program->fresh();
    }

    public function destroy(Program $program): void
    {
        $program->delete();
    }

    public function allActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Program::where('is_active', true)->orderBy('order')->orderBy('title')->get();
    }
}
