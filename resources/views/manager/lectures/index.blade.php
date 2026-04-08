<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Lectures</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $course->title }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('manager.courses.edit', $course) }}" class="btn-muted">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Course
            </a>
            <a href="{{ route('manager.lectures.create', $course) }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Lecture
            </a>
        </div>
    </div>

    @if($lectures->isEmpty())
        <div class="surface-card flex flex-col items-center py-16 text-center" data-aos="fade-up">
            <svg class="h-16 w-16 text-slate-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-lg font-semibold text-slate-700">No lectures yet</h3>
            <p class="text-sm text-slate-400 mt-1 mb-4">Add your first lecture to this course.</p>
            <a href="{{ route('manager.lectures.create', $course) }}" class="btn-primary">Add First Lecture</a>
        </div>
    @else
        <div class="space-y-3" data-aos="fade-up">
            @foreach($lectures as $lecture)
                <div class="surface-card flex items-center gap-4 p-4">
                    {{-- Order badge --}}
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-sm font-bold text-indigo-700">
                        {{ $lecture->order }}
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-900">{{ $lecture->title }}</p>
                        <div class="flex flex-wrap gap-3 mt-1 text-xs text-slate-500">
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $lecture->questions_count }} MCQs
                            </span>
                            @if($lecture->scheduled_at)
                                <span class="flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $lecture->scheduled_at->format('d M Y, h:i A') }}
                                </span>
                            @endif

                            @if($lecture->questions_count < 10)
                                <span class="badge-amber">⚠ Needs {{ 10 - $lecture->questions_count }} more MCQs</span>
                            @else
                                <span class="badge-emerald">✓ Quiz ready</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('manager.quiz.index', $lecture) }}"
                           class="btn-muted !py-1.5 !px-3 text-xs">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Quiz
                        </a>
                        <a href="{{ route('manager.lectures.edit', [$course, $lecture]) }}"
                           class="btn-muted !py-1.5 !px-3 text-xs">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('manager.lectures.destroy', [$course, $lecture]) }}"
                              onsubmit="return confirm('Delete lecture {{ $lecture->order }}?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger !py-1.5 !px-3 text-xs">Del</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-portal-layout>
