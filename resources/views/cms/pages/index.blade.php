@extends('cms.layouts.app')
@section('title', 'Page Builder')
@section('page-title', 'Page Builder')
@section('breadcrumb', 'Pages')

@section('content')
    <div class="space-y-6" x-data="{
        tab: '{{ request('tab', 'pages') }}',
    
        /* ── Testimonial modal ── */
        tModal: false,
        tEdit: null,
        tForm: { author: '', role: '', company: '', content: '', rating: 5, featured: false, is_active: true },
        openAddT() {
            this.tEdit = null;
            this.tForm = { author: '', role: '', company: '', content: '', rating: 5, featured: false, is_active: true };
            this.tModal = true;
        },
        openEditT(t) {
            this.tEdit = t;
            this.tForm = { author: t.author, role: t.role || '', company: t.company || '', content: t.content, rating: t.rating, featured: t.featured, is_active: t.is_active };
            this.tModal = true;
        },
    
        /* ── Category modal ── */
        cModal: false,
        cEdit: null,
        cForm: { name: '', slug: '', description: '', color: '#3b82f6', order: 0, is_active: true },
        openAddC() {
            this.cEdit = null;
            this.cForm = { name: '', slug: '', description: '', color: '#3b82f6', order: 0, is_active: true };
            this.cModal = true;
        },
        openEditC(c) {
            this.cEdit = c;
            this.cForm = { name: c.name, slug: c.slug, description: c.description || '', color: c.color || '#3b82f6', order: c.order, is_active: c.is_active };
            this.cModal = true;
        },
    
        /* Auto-slug helper */
        slugify(str) { return str.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); },
    
        init() {
            /* Bridge for DataTable action buttons → Alpine modals */
            window.__openEditT = (data) => this.openEditT(data);
            window.__openEditC = (data) => this.openEditC(data);
    
            this.$watch('tab', (val) => {
                const ids = { pages: '#pages-table', testimonials: '#testimonials-table', categories: '#categories-table', posts: '#posts-table' };
                const id = ids[val];
                if (id && $.fn.dataTable && $.fn.dataTable.isDataTable(id)) {
                    $(id).DataTable().columns.adjust();
                }
            });
        }
    }">

        {{-- Flash --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Tab bar --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="flex overflow-x-auto border-b border-slate-200 dark:border-slate-700">
                @foreach ([['pages', 'Pages', 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'], ['testimonials', 'Testimonials', 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'], ['categories', 'Categories', 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a2 2 0 012-2h2z'], ['posts', 'Posts', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z']] as [$key, $label, $icon])
                    <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}'
                            ?
                            'border-b-2 border-brand-600 text-brand-700 dark:text-brand-400 bg-brand-50/50 dark:bg-brand-900/10' :
                            'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'"
                        class="flex items-center gap-2 px-5 py-3.5 text-sm font-medium whitespace-nowrap transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- ────────────────────── PAGES tab ────────────────────────────── --}}
            <div x-show="tab === 'pages'" x-cloak class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white">All Pages</h3>
                    <a href="{{ route('cms.pages.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        New Page
                    </a>
                </div>

                {!! $dataTable->table(['class' => 'min-w-full text-sm']) !!}
            </div>

            {{-- ────────────────────── TESTIMONIALS tab ─────────────────────── --}}
            <div x-show="tab === 'testimonials'" x-cloak class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white">Testimonials</h3>
                    <button @click="openAddT()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Testimonial
                    </button>
                </div>

                {!! $testimonialsDataTable->table(['class' => 'min-w-full text-sm']) !!}
            </div>

            {{-- ────────────────────── CATEGORIES tab ────────────────────────── --}}
            <div x-show="tab === 'categories'" x-cloak class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white">Post Categories</h3>
                    <button @click="openAddC()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Category
                    </button>
                </div>

                {!! $categoriesDataTable->table(['class' => 'min-w-full text-sm']) !!}
            </div>

            {{-- ────────────────────── POSTS tab ───────────────────────────────── --}}
            <div x-show="tab === 'posts'" x-cloak class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white">Posts</h3>
                    <a href="{{ route('cms.pages.posts.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        New Post
                    </a>
                </div>

                {!! $postsDataTable->table(['class' => 'min-w-full text-sm']) !!}
            </div>
        </div>

        {{-- ══════════════ TESTIMONIAL MODAL ══════════════ --}}
        <div x-show="tModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.away="tModal = false"
                class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h2 class="font-semibold text-slate-900 dark:text-white"
                        x-text="tEdit ? 'Edit Testimonial' : 'Add Testimonial'"></h2>
                    <button @click="tModal = false"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form method="POST"
                    :action="tEdit ? `{{ url('cms/pages/testimonials') }}/` + tEdit.id :
                        '{{ route('cms.pages.testimonials.store') }}'"
                    class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="tEdit ? 'PUT' : 'POST'">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Author
                                *</label>
                            <input type="text" name="author" x-model="tForm.author" required
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Role</label>
                            <input type="text" name="role" x-model="tForm.role"
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Company</label>
                            <input type="text" name="company" x-model="tForm.company"
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Rating
                                (1–5)</label>
                            <input type="number" name="rating" x-model="tForm.rating" min="1" max="5"
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Content
                            *</label>
                        <textarea name="content" rows="3" required x-model="tForm.content"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 resize-none"></textarea>
                    </div>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="featured" value="1" :checked="tForm.featured"
                                @change="tForm.featured = $event.target.checked" class="rounded">
                            Featured
                        </label>
                        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="tForm.is_active"
                                @change="tForm.is_active = $event.target.checked" class="rounded">
                            Active
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="tModal = false"
                            class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition"
                            x-text="tEdit ? 'Save Changes' : 'Add Testimonial'">
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ══════════════ CATEGORY MODAL ══════════════ --}}
        <div x-show="cModal" x-cloak x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.away="cModal = false"
                class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h2 class="font-semibold text-slate-900 dark:text-white"
                        x-text="cEdit ? 'Edit Category' : 'Add Category'"></h2>
                    <button @click="cModal = false"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form method="POST"
                    :action="cEdit ? `{{ url('cms/pages/post-categories') }}/` + cEdit.id :
                        '{{ route('cms.pages.post-categories.store') }}'"
                    class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="cEdit ? 'PUT' : 'POST'">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Name
                                *</label>
                            <input type="text" name="name" x-model="cForm.name" required
                                @input="if (!cEdit) cForm.slug = slugify(cForm.name)"
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Slug
                                *</label>
                            <input type="text" name="slug" x-model="cForm.slug" required
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="color" x-model="cForm.color"
                                    class="h-9 w-14 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 cursor-pointer p-0.5">
                                <input type="text" x-model="cForm.color" placeholder="#3b82f6"
                                    class="flex-1 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Order</label>
                            <input type="number" name="order" x-model="cForm.order" min="0"
                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                        <textarea name="description" rows="2" x-model="cForm.description"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 resize-none"></textarea>
                    </div>
                    <div>
                        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="cForm.is_active"
                                @change="cForm.is_active = $event.target.checked" class="rounded">
                            Active
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="cModal = false"
                            class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition"
                            x-text="cEdit ? 'Save Changes' : 'Add Category'">
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    {!! $postsDataTable->scripts() !!}
    {!! $testimonialsDataTable->scripts() !!}
    {!! $categoriesDataTable->scripts() !!}
@endpush
