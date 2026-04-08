<x-portal-layout>

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- Main: content + quiz --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Lecture content --}}
            <div class="surface-card" data-aos="fade-up">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100">
                        <span class="text-sm font-bold text-indigo-700">{{ $lecture->order }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-indigo-600 font-medium">Lecture {{ $lecture->order }}</p>
                        <h1 class="text-xl font-bold text-slate-900">{{ $lecture->title }}</h1>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line text-sm">
                    {{ $lecture->content }}
                </div>
            </div>

            {{-- Quiz --}}
            <div class="surface-card" data-aos="fade-up">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Lecture Quiz</h2>
                        <p class="text-sm text-slate-500 mt-0.5">{{ count($questions) }} questions · Minimum 60% to pass</p>
                    </div>
                    <span class="badge-indigo">MCQ</span>
                </div>

                @if(empty($questions))
                    <div class="flex flex-col items-center py-8 text-center">
                        <svg class="h-10 w-10 text-slate-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-slate-400">No quiz available for this lecture yet.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('student.learn.submit', [$course, $lecture]) }}"
                          x-data="{ answered: {} }"
                          class="space-y-5">
                        @csrf

                        @foreach($questions as $index => $question)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="font-semibold text-slate-800 mb-3">
                                    <span class="text-indigo-600">Q{{ $index + 1 }}.</span>
                                    {{ $question->question_text }}
                                </p>
                                <div class="space-y-2">
                                    @foreach($question->options as $option)
                                        <label class="quiz-option">
                                            <input type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   value="{{ $option->id }}"
                                                   class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                                   required>
                                            <span class="text-sm text-slate-700">{{ $option->option_text }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="flex items-center justify-between pt-2">
                            <p class="text-xs text-slate-500">All questions are required</p>
                            <button type="submit" class="btn-primary">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Submit Quiz
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Sidebar: course outline --}}
        <div class="space-y-4">
            <div class="surface-card sticky top-24" data-aos="fade-left">
                <h3 class="text-sm font-semibold text-slate-700 mb-4 uppercase tracking-wider">Course Outline</h3>

                <a href="{{ route('student.learn.course', $course) }}"
                   class="flex items-center gap-2 text-sm text-indigo-600 hover:underline mb-4">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to course
                </a>

                <div class="space-y-1 max-h-80 overflow-y-auto scrollbar-hide">
                    @foreach($course->lectures()->orderBy('order')->get() as $lec)
                        <div class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm
                            {{ $lec->id === $lecture->id ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md
                                {{ $lec->id === $lecture->id ? 'bg-indigo-600 text-white text-xs' : 'bg-slate-200 text-slate-500 text-xs' }}">
                                {{ $lec->order }}
                            </span>
                            {{ \Illuminate\Support\Str::limit($lec->title, 28) }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-sm font-semibold text-slate-700 mb-3">Quiz Info</h3>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        60% pass mark required
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Questions randomly ordered
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Passing unlocks next lecture
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Unlimited retries allowed
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-portal-layout>
