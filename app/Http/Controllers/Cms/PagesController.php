<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\PagesDataTable;
use App\DataTables\PostCategoriesDataTable;
use App\DataTables\PostsDataTable;
use App\DataTables\TestimonialsDataTable;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Testimonial;
use App\Services\PageBuilder\PageBuilderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PagesController extends Controller
{
    public function __construct(private PageBuilderService $builder)
    {
    }

    // ─── Pages ─────────────────────────────────────────────────────────────────

    public function index(
        PagesDataTable $pagesDataTable,
        PostsDataTable $postsDataTable,
        TestimonialsDataTable $testimonialsDataTable,
        PostCategoriesDataTable $categoriesDataTable,
    ): mixed {
        $sharedData = [
            'postsDataTable' => $postsDataTable->html(),
            'testimonialsDataTable' => $testimonialsDataTable->html(),
            'categoriesDataTable' => $categoriesDataTable->html(),
        ];

        if (request('dt') === 'posts') {
            return $postsDataTable->render('cms.pages.index', $sharedData);
        }
        if (request('dt') === 'testimonials') {
            return $testimonialsDataTable->render('cms.pages.index', $sharedData);
        }
        if (request('dt') === 'categories') {
            return $categoriesDataTable->render('cms.pages.index', $sharedData);
        }

        return $pagesDataTable->render('cms.pages.index', $sharedData);
    }

    public function create()
    {
        $page = null;
        $sections = collect();
        $categories = PostCategory::active()->ordered()->get(['id', 'name', 'slug']);

        return view('cms.pages.form', compact('page', 'sections', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages|regex:/^[a-z0-9\-]+$/',
            'type' => 'required|in:home,about,contact,custom',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $page = Page::create($data);
        $sections = json_decode($request->input('sections_json', '[]'), true) ?? [];
        $this->saveSections($page, $sections);

        return redirect()->route('cms.pages.index')->with('success', "Page \"{$page->title}\" created.");
    }

    public function edit(Page $page)
    {
        $sections = $page->allSections()->get();
        $categories = PostCategory::active()->ordered()->get(['id', 'name', 'slug']);

        return view('cms.pages.form', compact('page', 'sections', 'categories'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id . '|regex:/^[a-z0-9\-]+$/',
            'type' => 'required|in:home,about,contact,custom',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $page->update($data);
        $sections = json_decode($request->input('sections_json', '[]'), true) ?? [];
        $this->saveSections($page, $sections);

        return redirect()->route('cms.pages.index')->with('success', "Page \"{$page->title}\" updated.");
    }

    public function destroy(Page $page)
    {
        $title = $page->title;
        $page->delete();

        return back()->with('success', "Page \"{$title}\" deleted.");
    }

    // ─── Testimonials ──────────────────────────────────────────────────────────

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'author' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string|max:2000',
            'rating' => 'integer|min:1|max:5',
        ]);

        Testimonial::create($data + [
            'featured' => $request->boolean('featured'),
            'is_active' => $request->boolean('is_active', true),
            'rating' => $data['rating'] ?? 5,
        ]);

        return back()->with('success', 'Testimonial added.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'author' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string|max:2000',
            'rating' => 'integer|min:1|max:5',
        ]);

        $testimonial->update($data + [
            'featured' => $request->boolean('featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Testimonial updated.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }

    // ─── Post Categories (modal CRUD) ──────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:post_categories|regex:/^[a-z0-9\-]+$/',
            'description' => 'nullable|string|max:2000',
            'color' => 'nullable|string|max:30',
            'order' => 'integer|min:0',
        ]);

        PostCategory::create($data + [
            'is_active' => $request->boolean('is_active', true),
            'order' => $data['order'] ?? 0,
        ]);

        return back()->with('success', 'Category added.');
    }

    public function updateCategory(Request $request, PostCategory $postCategory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:post_categories,slug,' . $postCategory->id . '|regex:/^[a-z0-9\-]+$/',
            'description' => 'nullable|string|max:2000',
            'color' => 'nullable|string|max:30',
            'order' => 'integer|min:0',
        ]);

        $postCategory->update($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Category updated.');
    }

    public function destroyCategory(PostCategory $postCategory)
    {
        $postCategory->delete();

        return back()->with('success', 'Category deleted.');
    }

    // ─── Blog Posts ────────────────────────────────────────────────────────────

    public function createPost()
    {
        $post = null;
        $categories = PostCategory::active()->ordered()->get(['id', 'name', 'slug']);

        return view('cms.posts.form', compact('post', 'categories'));
    }

    public function storePost(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:post_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts|regex:/^[a-z0-9\-]+$/',
            'excerpt' => 'nullable|string|max:1000',
            'body' => 'nullable|string',
            'cover_image' => 'nullable|string|max:500',
            'tags' => 'nullable|string|max:500',
            'order' => 'integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $tags = !empty($data['tags'])
            ? array_values(array_filter(array_map('trim', explode(',', $data['tags']))))
            : null;

        Post::create(array_merge($data, [
            'author_id' => auth()->id(),
            'tags' => $tags,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'order' => $data['order'] ?? 0,
        ]));

        return redirect()->route('cms.pages.index', ['tab' => 'posts'])
            ->with('success', 'Post created.');
    }

    public function editPost(Post $post)
    {
        $categories = PostCategory::active()->ordered()->get(['id', 'name', 'slug']);

        return view('cms.posts.form', compact('post', 'categories'));
    }

    public function updatePost(Request $request, Post $post)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:post_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id . '|regex:/^[a-z0-9\-]+$/',
            'excerpt' => 'nullable|string|max:1000',
            'body' => 'nullable|string',
            'cover_image' => 'nullable|string|max:500',
            'tags' => 'nullable|string|max:500',
            'order' => 'integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $tags = !empty($data['tags'])
            ? array_values(array_filter(array_map('trim', explode(',', $data['tags']))))
            : null;

        $post->update(array_merge($data, [
            'tags' => $tags,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]));

        return redirect()->route('cms.pages.index', ['tab' => 'posts'])
            ->with('success', 'Post updated.');
    }

    public function destroyPost(Post $post)
    {
        $post->delete();

        return back()->with('success', 'Post deleted.');
    }

    // ─── Image Upload ──────────────────────────────────────────────────────────

    public function uploadImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
        ]);

        $path = $request->file('image')->store('page-images', 'public');

        return response()->json(['url' => Storage::url($path)]);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    private function saveSections(Page $page, array $sections): void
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
}

