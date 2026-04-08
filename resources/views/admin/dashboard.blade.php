<x-portal-layout>

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h1 class="section-title">Platform Overview</h1>
            <p class="mt-1 text-sm text-slate-500">Welcome back — here's what's happening on LMS Pro.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add User
            </a>
        </div>
    </div>

    {{-- Stats grid --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-8" data-aos="fade-up">

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100">
                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Users</p>
                <p class="text-3xl font-bold text-slate-900">{{ $totalUsers }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-100">
                <svg class="h-6 w-6 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Managers</p>
                <p class="text-3xl font-bold text-slate-900">{{ $managers }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100">
                <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Courses</p>
                <p class="text-3xl font-bold text-slate-900">{{ $courses }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-100">
                <svg class="h-6 w-6 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Students</p>
                <p class="text-3xl font-bold text-slate-900">{{ $students }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100">
                <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Enrollments</p>
                <p class="text-3xl font-bold text-slate-900">{{ $enrollments }}</p>
            </div>
        </div>

        <div class="stat-card flex items-center gap-4 border-l-4 border-l-indigo-500">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50">
                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Platform Revenue</p>
                <p class="text-2xl font-bold text-slate-900">PKR {{ number_format($revenue, 0) }}</p>
                <p class="text-xs text-slate-400">Demo mode</p>
            </div>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="grid gap-4 sm:grid-cols-3 mb-8" data-aos="fade-up" data-aos-delay="100">
        <a href="{{ route('admin.users.index') }}"
           class="surface-card card-hover flex items-center gap-4 p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Manage Users</p>
                <p class="text-sm text-slate-500">Create managers & students</p>
            </div>
            <svg class="ml-auto h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="surface-card card-hover flex items-center gap-4 p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-600">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Categories</p>
                <p class="text-sm text-slate-500">Organize course topics</p>
            </div>
            <svg class="ml-auto h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>

        <a href="{{ route('courses.index') }}"
           class="surface-card card-hover flex items-center gap-4 p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-slate-900">View Catalog</p>
                <p class="text-sm text-slate-500">Browse all courses</p>
            </div>
            <svg class="ml-auto h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- Platform health --}}
    <div class="surface-card" data-aos="fade-up" data-aos-delay="150">
        <h2 class="text-lg font-semibold text-slate-900 mb-4">Platform Health</h2>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-slate-600">Student engagement</span>
                    <span class="font-medium text-slate-800">{{ $totalUsers > 0 ? number_format(($students / max($totalUsers, 1)) * 100, 0) : 0 }}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $totalUsers > 0 ? ($students / max($totalUsers, 1)) * 100 : 0 }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-slate-600">Course adoption (enrollments / courses)</span>
                    <span class="font-medium text-slate-800">{{ $courses > 0 ? number_format(($enrollments / max($courses, 1)), 1) : 0 }} avg</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ min(($enrollments / max($courses * 10, 1)) * 100, 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
</x-portal-layout>
