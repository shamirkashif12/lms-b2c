<x-portal-layout>

    {{-- Course header --}}
    <div class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 text-white">
        <div class="flex flex-col md:flex-row">
            <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/640/360' }}"
                 class="h-48 w-full object-cover md:h-auto md:w-64 md:shrink-0" alt="">
            <div class="flex flex-col justify-between p-6">
                <div>
                    <p class="text-xs font-medium text-indigo-400 mb-1">{{ $course->category->name }}</p>
                    <h1 class="text-xl font-bold leading-snug">{{ $course->title }}</h1>
                    <p class="text-sm text-slate-300 mt-2">By {{ $course->lecturer_name ?: $course->manager->name }}</p>
                </div>
                <div class="mt-4">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-300">Overall Progress</span>
                        <span class="font-bold text-white">{{ $enrollment->progress }}%</span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-white/20">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-cyan-400 transition-all duration-700"
                             style="width: {{ $enrollment->progress }}%"></div>
                    </div>
                    <div class="flex gap-4 mt-3 text-xs text-slate-400">
                        <span>{{ $lectures->count() }} lectures</span>
                        <span>•</span>
                        <span>{{ $course->duration ?: '8 weeks' }}</span>
                        <span>•</span>
                        <span>{{ $course->difficulty_level ?: 'Beginner' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lecture list --}}
    <div>
        <h2 class="text-lg font-semibold text-slate-900 mb-4">Course Curriculum</h2>
        <div class="space-y-3" data-aos="fade-up">
            @foreach($lectures as $lecture)
                @php $unlocked = $isUnlocked($lecture); @endphp

                <div class="surface-card flex items-center gap-4 p-4 {{ !$unlocked ? 'opacity-75' : '' }}">
                    {{-- Status icon --}}
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl
                        {{ $unlocked ? 'bg-indigo-100' : 'bg-slate-100' }}">
                        @if(!$unlocked)
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        @else
                            <span class="text-sm font-bold text-indigo-700">{{ $lecture->order }}</span>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-900">{{ $lecture->title }}</p>
                        <div class="flex flex-wrap gap-3 mt-1 text-xs text-slate-500">
                            <span>{{ $lecture->questions->count() }} MCQ quiz</span>
                            @if($lecture->scheduled_at)
                                <span>Available: {{ $lecture->scheduled_at->format('d M Y') }}</span>
                            @endif
                            @if(!$unlocked)
                                <span class="text-amber-600">Complete previous quiz to unlock</span>
                            @endif
                        </div>
                    </div>

                    @if($unlocked)
                        <a href="{{ route('student.learn.lecture', [$course, $lecture]) }}"
                           class="btn-primary shrink-0 !py-2 text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Open
                        </a>
                    @else
                        <div class="badge-slate shrink-0">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Locked
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-portal-layout>
