<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'LMS Pro') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50">

@php
    $user = auth()->user();
    $isAdmin   = $user?->hasRole('super_admin');
    $isManager = $user?->hasRole('manager');
    $isStudent = $user?->hasRole('student');
    $initials  = collect(explode(' ', $user?->name ?? 'U'))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');

    $currentRoute = request()->route()?->getName() ?? '';

    if ($isAdmin) {
        $portalLabel = 'Admin Portal';
        $portalColor = 'from-slate-800 to-slate-900';
        $accentColor = 'indigo';
        $navItems = [
            ['route' => 'admin.dashboard',     'label' => 'Dashboard',   'match' => 'admin.dashboard',    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['route' => 'admin.users.index',   'label' => 'Users',       'match' => 'admin.users',        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'],
            ['route' => 'admin.categories.index', 'label' => 'Categories', 'match' => 'admin.categories', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>'],
        ];
    } elseif ($isManager) {
        $portalLabel = 'Manager Portal';
        $portalColor = 'from-slate-800 to-slate-900';
        $accentColor = 'cyan';
        $navItems = [
            ['route' => 'manager.dashboard',       'label' => 'Dashboard', 'match' => 'manager.dashboard',       'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['route' => 'manager.courses.index',   'label' => 'Courses',   'match' => 'manager.courses',         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
        ];
    } else {
        $portalLabel = 'Student Portal';
        $portalColor = 'from-slate-800 to-slate-900';
        $accentColor = 'indigo';
        $navItems = [
            ['route' => 'student.dashboard', 'label' => 'My Dashboard', 'match' => 'student.dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['route' => 'courses.index',     'label' => 'Browse Courses', 'match' => 'courses',         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>'],
        ];
    }
@endphp

<div x-data="{ sidebarOpen: false }" class="flex min-h-screen">

    {{-- ── Mobile sidebar overlay ──────────────────────────── --}}
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/50 lg:hidden"
         style="display:none;"></div>

    {{-- ── Sidebar ──────────────────────────────────────────── --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-gradient-to-b {{ $portalColor }} transition-transform duration-300 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Brand --}}
        <div class="flex h-16 items-center gap-3 px-5 border-b border-white/10">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-cyan-500 shadow">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-white">LMS Pro</p>
                <p class="text-xs text-slate-400">{{ $portalLabel }}</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            @foreach($navItems as $item)
                @php
                    $isActive = str_starts_with($currentRoute, $item['match']);
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="sidebar-link {{ $isActive ? 'active' : '' }}"
                   @click="sidebarOpen = false">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        {!! $item['icon'] !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="my-3 border-t border-white/10"></div>

            <a href="{{ route('home') }}" class="sidebar-link" @click="sidebarOpen = false">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Back to Site</span>
            </a>
        </nav>

        {{-- User info --}}
        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-xl px-3 py-2.5">
                <div class="avatar h-9 w-9 shrink-0 text-sm">{{ $initials }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ $user?->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $user?->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button class="sidebar-link w-full text-rose-400 hover:text-rose-300 hover:bg-rose-500/10">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main content area ────────────────────────────────── --}}
    <div class="flex flex-1 flex-col lg:pl-64">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur-sm sm:px-6">
            <div class="flex items-center gap-3">
                {{-- Mobile menu toggle --}}
                <button @click="sidebarOpen = !sidebarOpen"
                        class="btn-icon lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Platform name --}}
                <span class="hidden text-sm font-medium text-slate-600 sm:block">LMS Pro</span>
            </div>

            <div class="flex items-center gap-2">
                {{-- Role badge --}}
                @if($isAdmin)
                    <span class="badge-indigo hidden sm:inline-flex">Super Admin</span>
                @elseif($isManager)
                    <span class="badge-cyan hidden sm:inline-flex">Manager</span>
                @else
                    <span class="badge-emerald hidden sm:inline-flex">Student</span>
                @endif

                {{-- Profile link --}}
                <a href="{{ route('profile.edit') }}" class="avatar h-8 w-8 text-xs">{{ $initials }}</a>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            @include('components.flash')
            {{ $slot }}
        </main>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ once: true, duration: 500 });</script>
</body>
</html>
