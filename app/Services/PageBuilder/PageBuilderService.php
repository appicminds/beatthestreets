<?php

namespace App\Services\PageBuilder;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Testimonial;
use Illuminate\Pagination\LengthAwarePaginator;

class PageBuilderService
{
    /** Fetch a single active page with its active, ordered sections. */
    public function getPage(string $slug): ?Page
    {
        return Page::with('sections')
            ->active()
            ->where('slug', $slug)
            ->first();
    }

    /** Paginated list of all pages (for CMS). */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Page::withCount('allSections')
            ->latest()
            ->paginate($perPage);
    }

    /** Create a page. */
    public function createPage(array $data): Page
    {
        return Page::create($data);
    }

    /** Update a page. */
    public function updatePage(Page $page, array $data): Page
    {
        $page->update($data);
        return $page->fresh();
    }

    /** Soft-delete a page. */
    public function deletePage(Page $page): void
    {
        $page->delete();
    }

    /** Replace all sections for a page in one atomic operation. */
    public function upsertSections(Page $page, array $sections): void
    {
        $page->allSections()->delete();

        foreach ($sections as $i => $sec) {
            PageSection::create([
                'page_id' => $page->id,
                'type' => $sec['type'],
                'content' => $sec['content'] ?? [],
                'order' => $i,
                'is_active' => isset($sec['is_active']) ? (bool) $sec['is_active'] : true,
            ]);
        }
    }

    /** Active testimonials; optionally featured-only. */
    public function getTestimonials(bool $featuredOnly = false): \Illuminate\Database\Eloquent\Collection
    {
        $query = Testimonial::active();
        if ($featuredOnly) {
            $query->featured();
        }
        return $query->latest()->get();
    }

    /** Active, ordered post categories. */
    public function getPostCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return PostCategory::active()->ordered()->get();
    }

    /** Active published posts, optionally filtered by category slug. */
    public function getPosts(?string $categorySlug = null, int $limit = 12): \Illuminate\Database\Eloquent\Collection
    {
        $query = Post::active()->published()
            ->with('category:id,name,slug,color')
            ->latest('published_at');

        if ($categorySlug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        return $query->limit($limit)->get();
    }
}

