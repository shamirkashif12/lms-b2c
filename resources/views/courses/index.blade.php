<x-app-layout>

    {{-- Page header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Discover Courses</h1>
        <p class="text-slate-500 mt-1">Learn from expert lecturers with guided lessons, quizzes, and real outcomes.</p>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-8 glass-card p-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by course title…"
                       class="field !pl-10">
            </div>
            <select name="category" class="field sm:w-56">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <select name="level" class="field sm:w-44">
                <option value="">All Levels</option>
                @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
                    <option value="{{ $level }}" @selected(request('level') === $level)>{{ $level }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 010 2H4a1 1 0 01-1-1zm3 4a1 1 0 011-1h10a1 1 0 010 2H7a1 1 0 01-1-1zm3 4a1 1 0 011-1h4a1 1 0 010 2h-4a1 1 0 01-1-1z"/>
                </svg>
                Filter
            </button>
            @if(request()->hasAny(['search', 'category', 'level']))
                <a href="{{ route('courses.index') }}" class="btn-muted shrink-0">Clear</a>
            @endif
        </div>
    </form>

    {{-- Results count --}}
    <p class="text-sm text-slate-500 mb-4">
        Showing {{ $courses->total() }} course{{ $courses->total() !== 1 ? 's' : '' }}
        @if(request('search')) for "<strong>{{ request('search') }}</strong>" @endif
    </p>

    {{-- Course grid --}}
    @if($courses->isEmpty())
        <div class="surface-card flex flex-col items-center py-16 text-center" data-aos="fade-up">
            <svg class="h-16 w-16 text-slate-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <h3 class="text-lg font-semibold text-slate-700">No courses found</h3>
            <p class="text-sm text-slate-400 mt-1 mb-4">Try different keywords or clear the filters.</p>
            <a href="{{ route('courses.index') }}" class="btn-muted">Clear Filters</a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <a href="{{ route('courses.show', $course) }}"
                   class="surface-card card-hover block p-0 overflow-hidden flex flex-col"
                   data-aos="fade-up">
                    <div class="relative">
                        <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/640/360' }}"
                             class="h-44 w-full object-cover" alt="">
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="badge bg-white/90 text-indigo-700 backdrop-blur font-semibold">
                                {{ $course->category->name }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="badge bg-white/90 text-slate-600 backdrop-blur">
                                {{ $course->difficulty_level ?: 'Beginner' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col flex-1 p-5">
                        <h3 class="font-bold text-slate-900 leading-snug">{{ $course->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">By {{ $course->lecturer_name ?: $course->manager->name }}</p>
                        <p class="text-sm text-slate-500 mt-2 flex-1 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($course->description, 100) }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                                </svg>
                                {{ $course->lectures()->count() }} lectures
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $course->duration ?: '8 weeks' }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $course->enrollments()->count() }} enrolled
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                            <span class="text-lg font-bold text-slate-900">PKR {{ number_format($course->price, 0) }}</span>
                            <span class="badge-indigo text-xs font-semibold">View Details →</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $courses->withQueryString()->links() }}
        </div>
    @endif

</x-app-layout>
