<x-app-layout>

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-1.5 text-sm mb-6 text-slate-500">
        <a href="{{ route('courses.index') }}" class="hover:text-indigo-600 transition">Courses</a>
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-slate-800 font-medium">{{ \Illuminate\Support\Str::limit($course->title, 50) }}</span>
    </nav>

    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Hero image + title --}}
            <div class="surface-card p-0 overflow-hidden" data-aos="fade-up">
                <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/1200/600' }}"
                     class="h-72 w-full object-cover" alt="">
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="badge-indigo">{{ $course->category->name }}</span>
                        <span class="badge-slate">{{ $course->difficulty_level ?: 'Beginner' }}</span>
                    </div>
                    <h1 class="text-3xl font-bold text-slate-900 leading-tight">{{ $course->title }}</h1>
                    <p class="text-slate-500 mt-3 leading-relaxed">{{ $course->description }}</p>

                    <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-4 py-5 border-y border-slate-100">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Lecturer</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $course->lecturer_name ?: $course->manager->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Duration</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $course->duration ?: '8 weeks' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Level</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $course->difficulty_level ?: 'Beginner' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Enrolled</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $course->enrollments()->count() }} students</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- What you'll learn --}}
            @if($course->what_you_learn)
                <div class="surface-card" data-aos="fade-up">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">What You'll Learn</h2>
                    <div class="text-slate-600 leading-relaxed whitespace-pre-line text-sm">
                        {{ $course->what_you_learn }}
                    </div>
                </div>
            @endif

            {{-- Curriculum --}}
            <div class="surface-card" data-aos="fade-up">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-slate-900">Course Curriculum</h2>
                    <span class="badge-indigo">{{ $course->lectures->count() }} lectures</span>
                </div>

                @if($course->lectures->isEmpty())
                    <p class="text-sm text-slate-400 py-4 text-center">No lectures published yet.</p>
                @else
                    <div class="space-y-2">
                        @foreach($course->lectures as $lecture)
                            <div class="flex items-center gap-4 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-600">
                                    {{ $lecture->order }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-slate-800 text-sm">{{ $lecture->title }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $lecture->questions()->count() }} MCQ quiz
                                        @if($lecture->scheduled_at)
                                            · {{ $lecture->scheduled_at->format('d M Y') }}
                                        @endif
                                    </p>
                                </div>
                                <svg class="h-4 w-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-4">
            <div class="glass-card p-6 sticky top-20" data-aos="fade-left">
                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Course Price</p>
                <p class="text-4xl font-bold text-slate-900 mt-1">PKR {{ number_format($course->price, 0) }}</p>

                <div class="my-4 space-y-2 text-sm text-slate-600">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $course->lectures->count() }} structured lectures
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        MCQ quiz per lecture
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Progress tracking dashboard
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Unlimited quiz retries
                    </div>
                </div>

                @auth
                    @if(auth()->user()->hasRole('student'))
                        @if($isEnrolled)
                            <a href="{{ route('student.learn.course', $course) }}" class="btn-success w-full">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Go to My Learning
                            </a>
                        @else
                            <a href="{{ route('checkout.show', $course) }}" class="btn-primary w-full">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                Enroll Now — Pay PKR {{ number_format($course->price, 0) }}
                            </a>
                        @endif
                    @else
                        <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-700">
                            Only student accounts can enroll in courses.
                        </div>
                    @endif
                @else
                    <div class="space-y-2">
                        <a href="{{ route('register') }}" class="btn-primary w-full">
                            Create Free Account & Enroll
                        </a>
                        <a href="{{ route('login') }}" class="btn-muted w-full text-center">
                            Already have an account? Login
                        </a>
                    </div>
                @endauth

                <p class="text-xs text-center text-slate-400 mt-4">
                    30-day satisfaction guarantee (demo content)
                </p>
            </div>

            {{-- Instructor --}}
            <div class="surface-card" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-sm font-semibold text-slate-700 mb-3">Instructor</h3>
                <div class="flex items-center gap-3">
                    @php $init = collect(explode(' ', $course->lecturer_name ?: $course->manager->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join(''); @endphp
                    <div class="avatar h-11 w-11 text-sm shrink-0">{{ $init }}</div>
                    <div>
                        <p class="font-semibold text-slate-800">{{ $course->lecturer_name ?: $course->manager->name }}</p>
                        <p class="text-xs text-slate-500">Course Instructor</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

</x-app-layout>
