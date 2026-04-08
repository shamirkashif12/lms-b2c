<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Course Categories</h1>
            <p class="mt-1 text-sm text-slate-500">Organize courses into discoverable topic categories.</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-5" data-aos="fade-up">

        {{-- Add category form --}}
        <div class="lg:col-span-2">
            <div class="surface-card sticky top-24">
                <h2 class="text-base font-semibold text-slate-900 mb-4">Add New Category</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="field-label">Category Name</label>
                        <input name="name" class="field" placeholder="e.g. Web Development" required>
                        <p class="field-hint">Keep it short and descriptive.</p>
                    </div>
                    <button class="btn-primary w-full">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Category
                    </button>
                </form>
            </div>
        </div>

        {{-- Categories list --}}
        <div class="lg:col-span-3">
            <div class="surface-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-semibold text-slate-900">All Categories</h2>
                    <span class="badge-indigo">{{ $categories->count() }} total</span>
                </div>

                @if($categories->isEmpty())
                    <div class="flex flex-col items-center py-12 text-center">
                        <svg class="h-12 w-12 text-slate-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <p class="text-slate-400 font-medium">No categories yet</p>
                        <p class="text-sm text-slate-400 mt-1">Add your first category using the form.</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach($categories as $category)
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 px-4 py-3.5 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100">
                                        <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">{{ $category->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $category->courses_count }} course{{ $category->courses_count !== 1 ? 's' : '' }}</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Delete category {{ addslashes($category->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon text-rose-400 hover:text-rose-600 hover:bg-rose-50">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-portal-layout>
