<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Quiz Builder</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $lecture->title }}</p>
        </div>
        <div class="flex items-center gap-2">
            @php $count = $questions->count(); $needed = max(0, 10 - $count); @endphp
            @if($count >= 10)
                <span class="badge-emerald">✓ {{ $count }} MCQs — Quiz ready</span>
            @else
                <span class="badge-amber">{{ $count }}/10 MCQs — Needs {{ $needed }} more</span>
            @endif

            <form method="POST" action="{{ route('manager.quiz.auto-generate', $lecture) }}">
                @csrf
                <button class="btn-muted !py-2 text-xs">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Auto-fill to 10
                </button>
            </form>

            <a href="{{ route('manager.lectures.index', $lecture->course) }}" class="btn-muted !py-2 text-xs">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-5">

        {{-- Add question form --}}
        <div class="lg:col-span-2">
            <div class="surface-card sticky top-24">
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-4">Add Question</h2>
                <form method="POST" action="{{ route('manager.quiz.store', $lecture) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="field-label">Question Text <span class="text-rose-500">*</span></label>
                        <textarea name="question_text" rows="3" class="field"
                                  placeholder="Write your MCQ question here…" required></textarea>
                    </div>

                    @for($i = 0; $i < 4; $i++)
                        <div>
                            <label class="field-label">Option {{ $i + 1 }}{{ $i === 0 ? ' <span class="text-slate-400 font-normal">(default correct if index=0)</span>' : '' }}</label>
                            <input type="text" name="options[]" class="field"
                                   placeholder="Option {{ $i + 1 }}" required>
                        </div>
                    @endfor

                    <div>
                        <label class="field-label">Correct Option Index (0–3)</label>
                        <select name="correct" class="field">
                            <option value="0">0 — Option 1 is correct</option>
                            <option value="1">1 — Option 2 is correct</option>
                            <option value="2">2 — Option 3 is correct</option>
                            <option value="3">3 — Option 4 is correct</option>
                        </select>
                    </div>

                    <button class="btn-primary w-full">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Question
                    </button>
                </form>
            </div>
        </div>

        {{-- Questions list --}}
        <div class="lg:col-span-3 space-y-3">
            @if($questions->isEmpty())
                <div class="surface-card flex flex-col items-center py-12 text-center">
                    <svg class="h-12 w-12 text-slate-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-medium text-slate-400">No questions yet</p>
                    <p class="text-sm text-slate-400 mt-1">Add your first MCQ using the form.</p>
                </div>
            @else
                @foreach($questions as $index => $question)
                    <div class="surface-card" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 flex-1">
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-xs font-bold text-indigo-700 mt-0.5">
                                    {{ $index + 1 }}
                                </div>
                                <p class="font-medium text-slate-800 leading-snug">{{ $question->question_text }}</p>
                            </div>
                            <form method="POST" action="{{ route('manager.quiz.destroy', $question) }}"
                                  onsubmit="return confirm('Delete this question?')">
                                @csrf @method('DELETE')
                                <button class="btn-icon text-rose-400 hover:text-rose-600 hover:bg-rose-50 shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            @foreach($question->options as $opt)
                                <div class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm
                                    {{ $opt->is_correct ? 'bg-emerald-50 border border-emerald-200 text-emerald-700 font-medium' : 'bg-slate-50 text-slate-600' }}">
                                    @if($opt->is_correct)
                                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <div class="h-3.5 w-3.5 shrink-0 rounded-full border-2 border-slate-300"></div>
                                    @endif
                                    {{ $opt->option_text }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-portal-layout>
