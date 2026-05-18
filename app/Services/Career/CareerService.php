<?php

namespace App\Services\Career;

use App\Filters\CareerFilter;
use App\Models\AssessmentAttempt;
use App\Models\Career;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CareerService
{
    public function paginate(Request $request): LengthAwarePaginator
    {
        return (new CareerFilter($request))
            ->apply(Career::query()->where('is_active', true))
            ->paginate($request->query('per_page', 15));
    }

    public function paginateAll(Request $request): LengthAwarePaginator
    {
        return (new CareerFilter($request))
            ->apply(Career::query())
            ->paginate($request->query('per_page', 15));
    }

    public function findBySlug(string $slug): Career
    {
        return Career::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function find(Career|int $career): Career
    {
        return $career instanceof Career ? $career : Career::findOrFail($career);
    }

    /**
     * Get the authenticated user's career matches from their latest completed career attempt.
     */
    public function getMyMatches(User $user): Collection
    {
        $attempt = AssessmentAttempt::with(['careerMatches.career'])
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('deck', fn($q) => $q->where('type', 'career_personality'))
            ->latest('completed_at')
            ->first();

        if (!$attempt) {
            return collect();
        }

        return $attempt->careerMatches->sortBy('rank')->values();
    }

    public function store(array $data, ?UploadedFile $image = null): Career
    {
        if ($image) {
            $data['image'] = $image->store('careers', 'public');
        }

        $data['slug'] = $this->uniqueSlug($data['name']);

        return Career::create($data);
    }

    public function update(Career $career, array $data, ?UploadedFile $image = null, bool $removeImage = false): Career
    {
        if ($image) {
            if ($career->image) {
                Storage::disk('public')->delete($career->image);
            }
            $data['image'] = $image->store('careers', 'public');
        } elseif ($removeImage && $career->image) {
            Storage::disk('public')->delete($career->image);
            $data['image'] = null;
        }

        if (isset($data['name']) && $data['name'] !== $career->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $career->id);
        }

        $career->update($data);

        return $career->fresh();
    }

    public function destroy(Career $career): void
    {
        if ($career->image) {
            Storage::disk('public')->delete($career->image);
        }

        $career->delete();
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (Career::where('slug', $slug)->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
