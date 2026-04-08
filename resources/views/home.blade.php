<x-app-layout>

    {{-- ── Hero ──────────────────────────────────────────────────────── --}}
    <section class="relative mb-16 overflow-hidden rounded-3xl bg-slate-900 px-8 py-14 md:px-14 md:py-20 text-white">
        {{-- Animated blobs --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="animate-[spin_35s_linear_infinite] absolute -top-24 -left-24 h-80 w-80 rounded-full bg-indigo-600 opacity-25 blur-3xl"></div>
            <div class="animate-[spin_28s_linear_infinite_reverse] absolute top-10 right-0 h-72 w-72 rounded-full bg-cyan-500 opacity-20 blur-3xl"></div>
            <div class="animate-[spin_42s_linear_infinite] absolute -bottom-16 left-1/3 h-64 w-64 rounded-full bg-fuchsia-600 opacity-20 blur-3xl"></div>
        </div>

        <div class="relative grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-xs font-medium backdrop-blur mb-5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Top-rated B2C Learning Platform
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight tracking-tight">
                    Learn in-demand<br>
                    <span class="bg-gradient-to-r from-indigo-400 via-cyan-400 to-emerald-400 bg-clip-text text-transparent">
                        skills that matter.
                    </span>
                </h1>
                <p class="mt-5 text-lg text-slate-300 max-w-lg leading-relaxed">
                    Guided courses with quiz-based lecture unlocking, measurable outcomes, and real progress tracking — built for serious learners.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('courses.index') }}" class="btn-primary text-base !px-7 !py-3">
                        Explore Courses
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-7 py-3 text-base font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        Get Started Free
                    </a>
                </div>

                <div class="mt-10 flex gap-8 text-center">
                    <div>
                        <p class="text-2xl font-bold">15k+</p>
                        <p class="text-xs text-slate-400 mt-0.5">Learners</p>
                    </div>
                    <div class="border-l border-white/20"></div>
                    <div>
                        <p class="text-2xl font-bold">92%</p>
                        <p class="text-xs text-slate-400 mt-0.5">Completion</p>
                    </div>
                    <div class="border-l border-white/20"></div>
                    <div>
                        <p class="text-2xl font-bold">200+</p>
                        <p class="text-xs text-slate-400 mt-0.5">Courses</p>
                    </div>
                </div>
            </div>

            {{-- Featured course previews --}}
            <div class="hidden lg:grid grid-cols-2 gap-3">
                @foreach($featuredCourses->take(4) as $course)
                    <a href="{{ route('courses.show', $course) }}"
                       class="group rounded-2xl bg-white/8 border border-white/10 overflow-hidden backdrop-blur transition hover:bg-white/15">
                        <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/400/220' }}"
                             class="h-24 w-full object-cover transition group-hover:scale-105" alt="">
                        <div class="p-3">
                            <p class="text-xs font-semibold leading-snug line-clamp-2">{{ $course->title }}</p>
                            <p class="text-xs text-slate-400 mt-1">PKR {{ number_format($course->price, 0) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ── Feature pillars ───────────────────────────────────────────── --}}
    <section class="mb-16" data-aos="fade-up">
        <div class="grid md:grid-cols-3 gap-5">
            @php $features = [
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>', 'title' => 'Quiz-gated Progression', 'desc' => 'Each lecture unlocks only after you pass the previous quiz — ensuring genuine understanding.', 'color' => 'indigo'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>', 'title' => 'Real Progress Tracking', 'desc' => 'Dashboard with completion percentage, quiz scores, and a clear picture of where you stand.', 'color' => 'cyan'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>', 'title' => 'Expert-led Courses', 'desc' => 'Learn from qualified lecturers with structured curriculum and practical MCQ assessments.', 'color' => 'emerald'],
            ]; @endphp

            @foreach($features as $f)
                <div class="surface-card flex flex-col gap-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-{{ $f['color'] }}-100">
                        <svg class="h-6 w-6 text-{{ $f['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            {!! $f['icon'] !!}
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $f['title'] }}</h3>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ── Featured courses ──────────────────────────────────────────── --}}
    <section class="mb-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Featured Courses</h2>
                <p class="text-slate-500 mt-1">Hand-picked courses to kickstart your journey.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-muted">
                View All
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredCourses as $course)
                <a href="{{ route('courses.show', $course) }}"
                   class="surface-card card-hover block p-0 overflow-hidden flex flex-col">
                    <div class="relative">
                        <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/640/360' }}"
                             class="h-44 w-full object-cover" alt="">
                        <div class="absolute top-3 left-3">
                            <span class="badge bg-white/90 text-indigo-700 backdrop-blur text-xs font-semibold">
                                {{ $course->category->name }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-col flex-1 p-5">
                        <h3 class="font-bold text-slate-900 leading-snug">{{ $course->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $course->lecturer_name ?: $course->manager->name }}</p>
                        <p class="text-sm text-slate-500 mt-2 flex-1 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($course->description, 90) }}
                        </p>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div class="flex gap-3 text-xs text-slate-500">
                                <span>{{ $course->duration ?: '8w' }}</span>
                                <span>·</span>
                                <span>{{ $course->difficulty_level ?: 'Beginner' }}</span>
                                <span>·</span>
                                <span>{{ $course->lectures()->count() }} lectures</span>
                            </div>
                            <span class="text-base font-bold text-slate-900">PKR {{ number_format($course->price, 0) }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ── Testimonials ───────────────────────────────────────────────── --}}
    <section class="mb-16" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-slate-900 mb-6">What Learners Say</h2>
        <div class="grid md:grid-cols-3 gap-5">
            @php $testimonials = [
                ['quote' => '"The structured unlock flow kept me accountable. I finally completed a full tech course!"', 'name' => 'Aisha Khan', 'role' => 'Web Developer'],
                ['quote' => '"Loved the practical MCQ quizzes and clear progress tracking. Feels like a premium platform."', 'name' => 'Umer Ali', 'role' => 'Data Analyst'],
                ['quote' => '"Great UX and very clear learning journey. I enrolled in two more courses immediately after finishing!"', 'name' => 'Sara Ahmed', 'role' => 'Product Designer'],
            ]; @endphp

            @foreach($testimonials as $t)
                <div class="surface-card flex flex-col gap-4">
                    <div class="flex gap-1">
                        @for($s = 0; $s < 5; $s++)
                            <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed flex-1">{{ $t['quote'] }}</p>
                    <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
                        @php $init = collect(explode(' ', $t['name']))->map(fn($w) => strtoupper($w[0]))->take(2)->join(''); @endphp
                        <div class="avatar h-9 w-9 text-xs shrink-0">{{ $init }}</div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $t['name'] }}</p>
                            <p class="text-xs text-slate-500">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ── FAQ ────────────────────────────────────────────────────────── --}}
    <section class="mb-16" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-slate-900 mb-6">Frequently Asked</h2>
        <div class="grid md:grid-cols-2 gap-4">
            @php $faqs = [
                ['q' => 'How do lecture unlocks work?', 'a' => 'You must pass the previous lecture\'s quiz with a minimum score of 60% to unlock the next lecture. This ensures you truly understand each concept.'],
                ['q' => 'Are quizzes randomised?', 'a' => 'Yes — question order is randomised on each attempt, making retries a genuine re-test rather than memorisation.'],
                ['q' => 'Can I retry a failed quiz?', 'a' => 'Yes, you can retry quizzes as many times as needed. We track your best score.'],
                ['q' => 'Is the checkout real?', 'a' => 'The payment flow is a Stripe-style demo — clicking Pay enrolls you without any real charge. Perfect for testing.'],
            ]; @endphp

            @foreach($faqs as $faq)
                <details class="surface-card group cursor-pointer" data-aos="fade-up">
                    <summary class="flex items-center justify-between font-semibold text-slate-900 list-none">
                        {{ $faq['q'] }}
                        <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180 shrink-0 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-3 text-sm text-slate-500 leading-relaxed">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    {{-- ── CTA Banner ─────────────────────────────────────────────────── --}}
    <section class="mb-16" data-aos="fade-up">
        <div class="rounded-3xl bg-gradient-to-br from-indigo-600 to-cyan-600 p-10 text-center text-white shadow-xl shadow-indigo-500/20">
            <h2 class="text-3xl font-bold">Ready to start learning?</h2>
            <p class="mt-3 text-indigo-100 text-lg max-w-xl mx-auto">Join 15,000+ learners already building their skills on LMS Pro.</p>
            <div class="mt-7 flex flex-wrap gap-3 justify-center">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-7 py-3 text-base font-bold text-indigo-700 shadow transition hover:shadow-lg hover:-translate-y-0.5">
                    Get Started Free
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/40 bg-white/15 px-7 py-3 text-base font-semibold text-white backdrop-blur transition hover:bg-white/25">
                    Browse Courses
                </a>
            </div>
        </div>
    </section>

    {{-- ── Footer ─────────────────────────────────────────────────────── --}}
    <footer class="rounded-2xl bg-slate-900 px-8 py-8 text-slate-300">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-cyan-500">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    </svg>
                </div>
                <span class="font-bold text-white">LMS Pro</span>
            </div>
            <div class="flex gap-6 text-sm">
                <a href="{{ route('courses.index') }}" class="hover:text-white transition">Courses</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-white transition">Register</a>
                @endauth
            </div>
            <p class="text-sm text-slate-500">© {{ date('Y') }} LMS Pro · support@lmspro.test</p>
        </div>
    </footer>

</x-app-layout>
