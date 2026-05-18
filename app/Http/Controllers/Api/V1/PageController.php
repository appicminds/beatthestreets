<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\PostFilter;
use App\Filters\TestimonialFilter;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactSubmitRequest;
use App\Models\ContactSubmission;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\System\ContactFormSubmittedAdminNotification;
use App\Services\PageBuilder\PageBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(private PageBuilderService $builder)
    {
    }

    /**
     * GET /api/v1/pages/{slug}
     * Returns an active page with its active sections.
     */
    public function show(string $slug): JsonResponse
    {
        $page = $this->builder->getPage($slug);

        if (!$page) {
            return ApiResponse::error('Page not found', 404, null, 'RESOURCE_NOT_FOUND');
        }

        return ApiResponse::success([
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'type' => $page->type,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'sections' => $page->sections->map(function ($s) {
                $data = [
                    'id' => $s->id,
                    'type' => $s->type,
                    'content' => $s->content,
                    'order' => $s->order,
                ];

                // Inline posts for blog sections
                if ($s->type === 'blog' && !empty($s->content['category_slug'])) {
                    $limit = (int) ($s->content['limit'] ?? 6);
                    $data['posts'] = Post::active()->published()
                        ->whereHas('category', fn($q) => $q->where('slug', $s->content['category_slug']))
                        ->with('category:id,name,slug,color')
                        ->latest('published_at')
                        ->limit($limit)
                        ->get(['id', 'title', 'slug', 'excerpt', 'cover_image', 'is_featured', 'published_at', 'category_id']);
                }

                return $data;
            })->values(),
        ], 'Page fetched');
    }

    /**
     * GET /api/v1/testimonials
     * Returns active testimonials with optional ?featured=1 filter.
     */
    public function testimonials(Request $request): JsonResponse
    {
        $query = Testimonial::active()->latest();

        if ($request->query('featured') !== null) {
            $featuredOnly = filter_var($request->query('featured'), FILTER_VALIDATE_BOOLEAN);
            if ($featuredOnly) {
                $query->featured();
            }
        }

        // Optional server-side filtering by author/company
        $testimonials = (new TestimonialFilter($request))->apply($query)->get([
            'id',
            'author',
            'role',
            'company',
            'content',
            'rating',
            'avatar',
            'featured',
        ]);

        return ApiResponse::success($testimonials, 'Testimonials fetched');
    }

    /**
     * GET /api/v1/post-categories
     * Returns active, ordered post categories.
     */
    public function postCategories(): JsonResponse
    {
        $categories = PostCategory::active()->ordered()
            ->withCount(['posts' => fn($q) => $q->where('is_active', true)])
            ->get(['id', 'name', 'slug', 'description', 'color', 'order']);

        return ApiResponse::success($categories, 'Post categories fetched');
    }

    /**
     * GET /api/v1/posts
     * Returns active published posts, filterable by ?category=slug, ?featured=1, ?limit=N.
     * Supports pagination via ?per_page=N and PostFilter search/sort.
     */
    public function posts(Request $request): JsonResponse
    {
        $query = Post::active()->published()
            ->with('category:id,name,slug,color')
            ->with('author:id,name');

        if ($limit = $request->query('limit')) {
            $posts = (new PostFilter($request))->apply($query)
                ->limit((int) $limit)
                ->get(['id', 'title', 'slug', 'excerpt', 'cover_image', 'is_featured', 'published_at', 'category_id', 'author_id']);

            return ApiResponse::success($posts, 'Posts fetched');
        }

        $posts = (new PostFilter($request))->apply($query)
            ->paginate((int) ($request->query('per_page', 12)));

        return ApiResponse::success($posts, 'Posts fetched');
    }

    /**
     * GET /api/v1/posts/{slug}
     * Returns a single active published post.
     */
    public function showPost(string $slug): JsonResponse
    {
        $post = Post::active()->published()
            ->with(['category:id,name,slug,color,description', 'author:id,name'])
            ->where('slug', $slug)
            ->first();

        if (!$post) {
            return ApiResponse::error('Post not found', 404, null, 'RESOURCE_NOT_FOUND');
        }

        return ApiResponse::success($post, 'Post fetched');
    }

    /**
     * POST /api/v1/contact
     * Submit a contact form.
     */
    public function contact(ContactSubmitRequest $request): JsonResponse
    {
        $submission = ContactSubmission::create(array_merge(
            $request->validated(),
            ['submitted_at' => now()]
        ));

        // Notify all Super Admin and Admin users
        $admins = User::role(['Super Admin', 'Admin'])->get();
        foreach ($admins as $admin) {
            $admin->notify(new ContactFormSubmittedAdminNotification($submission));
        }

        return ApiResponse::success(null, 'Your message has been sent. We will get back to you soon.', 201);
    }
}
