<form method="POST" action="{{ $action }}" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="lg:col-span-2 space-y-5">
        <div class="surface-card space-y-5">
            <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Lecture Content</h3>

            <div>
                <label class="field-label">Lecture Title <span class="text-rose-500">*</span></label>
                <input name="title" value="{{ old('title', $lecture?->title) }}"
                       class="field" placeholder="e.g. Introduction to HTML" required>
                @error('title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="field-label">Lecture Content <span class="text-rose-500">*</span></label>
                <textarea name="content" rows="14" class="field font-mono text-sm"
                          placeholder="Write the lecture content here. Students will read this before taking the quiz…">{{ old('content', $lecture?->content) }}</textarea>
                <p class="field-hint">Supports plain text. Aim for 300–800 words for best comprehension.</p>
                @error('content') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="surface-card space-y-5">
            <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Settings</h3>

            @if($lecture)
                <div>
                    <label class="field-label">Order / Position</label>
                    <input name="order" type="number" min="1"
                           value="{{ old('order', $lecture->order) }}"
                           class="field" placeholder="1">
                    <p class="field-hint">Set the position in the course sequence.</p>
                </div>
            @endif

            <div>
                <label class="field-label">Schedule Date & Time</label>
                <input name="scheduled_at" type="datetime-local"
                       value="{{ old('scheduled_at', $lecture?->scheduled_at?->format('Y-m-d\TH:i')) }}"
                       class="field">
                <p class="field-hint">Leave blank to publish immediately.</p>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            {{ $method === 'POST' ? 'Create Lecture' : 'Save Changes' }}
        </button>
    </div>
</form>
