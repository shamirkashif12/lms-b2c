<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Manager Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Manage your courses and track student performance.</p>
        </div>
        <a href="{{ route('manager.courses.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New Course
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-3 mb-8" data-aos="fade-up">
        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100">
                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Courses</p>
                <p class="text-3xl font-bold text-slate-900">{{ $totalCourses }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100">
                <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Enrolled Students</p>
                <p class="text-3xl font-bold text-slate-900">{{ $totalStudents }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4 border-l-4 border-l-indigo-500">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50">
                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Revenue</p>
                <p class="text-2xl font-bold text-slate-900">PKR {{ number_format($revenue, 0) }}</p>
                <p class="text-xs text-slate-400">Demo mode</p>
            </div>
        </div>
    </div>

    {{-- Course performance table --}}
    <div class="surface-card" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-semibold text-slate-900">Course Performance</h2>
            <a href="{{ route('manager.courses.index') }}" class="btn-muted !py-1.5 text-xs">
                View All Courses
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        @if($coursePerformance->isEmpty())
            <div class="flex flex-col items-center py-12 text-center">
                <svg class="h-12 w-12 text-slate-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="font-medium text-slate-400">No courses yet</p>
                <a href="{{ route('manager.courses.create') }}" class="mt-3 btn-primary text-sm">Create your first course</a>
            </div>
        @else
            <div class="overflow-x-auto -mx-6 px-6">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Category</th>
                            <th class="text-center">Lectures</th>
                            <th class="text-center">Enrollments</th>
                            <th class="text-center">Revenue</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coursePerformance as $course)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/60/60' }}"
                                             class="h-10 w-10 rounded-lg object-cover shrink-0" alt="">
                                        <div>
                                            <p class="font-medium text-slate-800">{{ \Illuminate\Support\Str::limit($course->title, 35) }}</p>
                                            <p class="text-xs text-slate-500">{{ $course->difficulty_level ?: 'Beginner' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-indigo">{{ $course->category->name }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="font-medium text-slate-700">{{ $course->lectures->count() }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="font-medium text-slate-700">{{ $course->enrollments_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-sm font-medium text-emerald-700">
                                        PKR {{ number_format($course->price * $course->enrollments_count, 0) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('manager.lectures.index', $course) }}"
                                       class="btn-muted !py-1.5 !px-3 text-xs">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-portal-layout>
