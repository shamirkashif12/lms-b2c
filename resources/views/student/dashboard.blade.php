<x-portal-layout>

    @php $user = auth()->user(); @endphp

    {{-- Welcome header --}}
    <div class="mb-8 flex items-center gap-4" data-aos="fade-up">
        @php $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join(''); @endphp
        <div class="avatar h-14 w-14 text-lg shrink-0">{{ $initials }}</div>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ explode(' ', $user->name)[0] }}!</h1>
            <p class="text-sm text-slate-500 mt-0.5">Keep up the great learning streak.</p>
        </div>
    </div>

    {{-- My courses --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-slate-900">My Courses</h2>
            <a href="{{ route('courses.index') }}" class="btn-muted !py-1.5 text-xs">
                Browse More
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        @if($enrollments->isEmpty())
            <div class="surface-card flex flex-col items-center py-12 text-center" data-aos="fade-up">
                <svg class="h-14 w-14 text-slate-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="font-semibold text-slate-700">No courses yet</h3>
                <p class="text-sm text-slate-400 mt-1 mb-4">Start learning by enrolling in a course.</p>
                <a href="{{ route('courses.index') }}" class="btn-primary">Browse Courses</a>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" data-aos="fade-up">
                @foreach($enrollments as $enrollment)
                    <div class="surface-card p-0 overflow-hidden flex flex-col">
                        <div class="relative">
                            <img src="{{ $enrollment->course->thumbnail ?: 'https://picsum.photos/seed/'.$enrollment->course->id.'/640/360' }}"
                                 class="h-36 w-full object-cover" alt="">
                            @if($enrollment->completed)
                                <div class="absolute inset-0 bg-emerald-900/60 flex items-center justify-center">
                                    <div class="flex flex-col items-center text-white text-center">
                                        <svg class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                        </svg>
                                        <span class="text-xs font-semibold">Completed!</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col flex-1 p-4">
                            <p class="text-xs text-indigo-600 font-medium">{{ $enrollment->course->category->name }}</p>
                            <h3 class="font-semibold text-slate-900 mt-1 leading-snug">
                                {{ \Illuminate\Support\Str::limit($enrollment->course->title, 50) }}
                            </h3>

                            <div class="mt-3 mb-2">
                                <div class="flex justify-between text-xs text-slate-500 mb-1.5">
                                    <span>Progress</span>
                                    <span class="font-semibold {{ $enrollment->progress >= 100 ? 'text-emerald-600' : 'text-slate-700' }}">
                                        {{ $enrollment->progress }}%
                                    </span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill {{ $enrollment->progress >= 100 ? 'from-emerald-500 to-emerald-400' : '' }}"
                                         style="width: {{ $enrollment->progress }}%"></div>
                                </div>
                            </div>

                            <div class="mt-auto pt-3">
                                <a href="{{ route('student.learn.course', $enrollment->course) }}"
                                   class="{{ $enrollment->completed ? 'btn-success' : 'btn-primary' }} w-full text-sm !py-2">
                                    {{ $enrollment->completed ? 'Review Course' : ($enrollment->progress > 0 ? 'Continue Learning' : 'Start Learning') }}
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Recent quiz scores --}}
    <div class="surface-card" data-aos="fade-up">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Recent Quiz Attempts</h2>

        @if($recentAttempts->isEmpty())
            <div class="flex flex-col items-center py-8 text-center">
                <svg class="h-10 w-10 text-slate-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-sm text-slate-400">No quiz attempts yet. Start a lecture to take your first quiz.</p>
            </div>
        @else
            <div class="overflow-x-auto -mx-6 px-6">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Lecture</th>
                            <th class="text-center">Score</th>
                            <th class="text-center">Result</th>
                            <th class="text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAttempts as $attempt)
                            <tr>
                                <td class="text-slate-700">{{ \Illuminate\Support\Str::limit($attempt->lecture->course->title, 30) }}</td>
                                <td class="text-slate-500 text-xs">{{ \Illuminate\Support\Str::limit($attempt->lecture->title, 30) }}</td>
                                <td class="text-center">
                                    <span class="font-semibold {{ $attempt->passed ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $attempt->score }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($attempt->passed)
                                        <span class="badge-emerald">Passed</span>
                                    @else
                                        <span class="badge-rose">Retry</span>
                                    @endif
                                </td>
                                <td class="text-right text-xs text-slate-400">
                                    {{ $attempt->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-portal-layout>
