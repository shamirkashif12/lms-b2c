<nav x-data="{ open: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 20"
     class="sticky top-0 z-50 border-b transition-all duration-300"
     :class="scrolled ? 'border-slate-200/80 bg-white/95 shadow-sm backdrop-blur-xl' : 'border-transparent bg-white/80 backdrop-blur'">

    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

        {{-- Brand --}}
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-500 shadow-md shadow-indigo-500/30 transition group-hover:shadow-lg">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gradient">LMS Pro</span>
            </a>

            <div class="hidden md:flex items-center gap-1 text-sm font-medium">
                <a href="{{ route('courses.index') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600 {{ request()->routeIs('courses.*') ? 'bg-indigo-50 text-indigo-600' : '' }}">
                    Courses
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                        Dashboard
                    </a>
                @endauth
            </div>
        </div>

        {{-- Desktop right --}}
        <div class="hidden md:flex items-center gap-2">
            @auth
                @php
                    $initials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                @endphp
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2.5 rounded-xl border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50">
                    <div class="avatar h-6 w-6 text-xs">{{ $initials }}</div>
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-muted !py-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-muted !py-2">Login</a>
                <a href="{{ route('register') }}" class="btn-primary !py-2">Get Started</a>
            @endauth
        </div>

        {{-- Mobile menu button --}}
        <button @click="open = !open" class="md:hidden btn-icon">
            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open"
         x-transition:enter="transition duration-200 ease-out"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-150 ease-in"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-slate-100 bg-white md:hidden"
         style="display:none">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('courses.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="open=false">
                Courses
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="open=false">
                    Dashboard
                </a>
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="open=false">
                    Profile
                </a>
                <div class="pt-1 pb-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="open=false">
                    Login
                </a>
                <a href="{{ route('register') }}" class="block rounded-xl bg-indigo-600 px-3 py-2.5 text-sm font-medium text-white" @click="open=false">
                    Get Started Free
                </a>
            @endauth
        </div>
    </div>
</nav>
