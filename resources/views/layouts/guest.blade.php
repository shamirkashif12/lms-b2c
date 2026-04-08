<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LMS Pro') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased">

    <div class="relative min-h-screen overflow-hidden bg-slate-900">
        {{-- Animated background blobs --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -left-20 h-96 w-96 animate-[spin_40s_linear_infinite] rounded-full bg-indigo-600 opacity-20 blur-3xl"></div>
            <div class="absolute top-1/2 -right-20 h-80 w-80 animate-[spin_30s_linear_infinite_reverse] rounded-full bg-cyan-500 opacity-20 blur-3xl"></div>
            <div class="absolute -bottom-20 left-1/3 h-72 w-72 animate-[spin_35s_linear_infinite] rounded-full bg-fuchsia-600 opacity-15 blur-3xl"></div>
        </div>

        <div class="relative flex min-h-screen">
            {{-- Left panel (visible on lg+) --}}
            <div class="hidden lg:flex lg:w-1/2 flex-col justify-between p-12">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-lg">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-white">LMS Pro</span>
                </a>

                <div>
                    <h1 class="text-4xl font-bold leading-tight text-white">
                        Learn smarter.<br>
                        <span class="bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">Grow faster.</span>
                    </h1>
                    <p class="mt-4 text-lg text-slate-300 max-w-md">
                        Join thousands of learners building real skills with guided courses, quiz-gated progression, and measurable outcomes.
                    </p>

                    <div class="mt-10 grid grid-cols-3 gap-6">
                        <div>
                            <p class="text-3xl font-bold text-white">15k+</p>
                            <p class="text-sm text-slate-400">Active Learners</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">92%</p>
                            <p class="text-sm text-slate-400">Completion Rate</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">200+</p>
                            <p class="text-sm text-slate-400">Courses</p>
                        </div>
                    </div>
                </div>

                <p class="text-sm text-slate-500">© {{ date('Y') }} LMS Pro. All rights reserved.</p>
            </div>

            {{-- Right panel - form --}}
            <div class="flex w-full items-center justify-center px-4 py-12 lg:w-1/2 lg:px-16">
                <div class="w-full max-w-md">
                    {{-- Mobile logo --}}
                    <div class="mb-8 text-center lg:hidden">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-lg">
                                <svg class="h-4.5 w-4.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-white">LMS Pro</span>
                        </a>
                    </div>

                    <div class="glass-card p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
