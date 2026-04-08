<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- Main fields --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="surface-card space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Course Information</h3>

                <div>
                    <label class="field-label">Course Title <span class="text-rose-500">*</span></label>
                    <input name="title" value="{{ old('title', $course?->title) }}"
                           class="field" placeholder="e.g. Complete Web Development Bootcamp" required>
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label">Lecturer Name</label>
                    <input name="lecturer_name" value="{{ old('lecturer_name', $course?->lecturer_name) }}"
                           class="field" placeholder="e.g. Dr. Aisha Khan">
                    <p class="field-hint">Leave blank to use your account name.</p>
                </div>

                <div>
                    <label class="field-label">Course Description <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="5" class="field"
                              placeholder="Provide a detailed overview of what this course covers…">{{ old('description', $course?->description) }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label">What Students Will Learn</label>
                    <textarea name="what_you_learn" rows="4" class="field"
                              placeholder="List the key outcomes students will achieve…">{{ old('what_you_learn', $course?->what_you_learn) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Sidebar fields --}}
        <div class="space-y-5">
            <div class="surface-card space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Details</h3>

                <div>
                    <label class="field-label">Price (PKR) <span class="text-rose-500">*</span></label>
                    <input name="price" type="number" step="0.01" min="0"
                           value="{{ old('price', $course?->price) }}"
                           class="field" placeholder="0.00" required>
                    @error('price') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label">Duration</label>
                    <input name="duration" value="{{ old('duration', $course?->duration) }}"
                           class="field" placeholder="e.g. 8 weeks, 20 hours">
                </div>

                <div>
                    <label class="field-label">Difficulty Level</label>
                    <select name="difficulty_level" class="field">
                        <option value="">Select level…</option>
                        @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
                            <option value="{{ $level }}" @selected(old('difficulty_level', $course?->difficulty_level) === $level)>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label">Category <span class="text-rose-500">*</span></label>
                    <select name="category_id" class="field" required>
                        <option value="">Choose category…</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $course?->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label">Thumbnail URL</label>
                    <input name="thumbnail" value="{{ old('thumbnail', $course?->thumbnail) }}"
                           class="field" placeholder="https://…"
                           id="thumbnailInput">
                    <p class="field-hint">Leave blank for auto-generated preview.</p>
                </div>

                @if($course?->thumbnail)
                    <div>
                        <p class="field-label">Current Thumbnail</p>
                        <img src="{{ $course->thumbnail }}" class="mt-1 h-28 w-full rounded-xl object-cover" alt="">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn-primary w-full">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $method === 'POST' ? 'Publish Course' : 'Save Changes' }}
            </button>
        </div>
    </div>
</form>
