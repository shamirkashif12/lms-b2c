<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Create New Course</h1>
            <p class="mt-1 text-sm text-slate-500">Fill in the course details below.</p>
        </div>
        <a href="{{ route('manager.courses.index') }}" class="btn-muted">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>

    @include('manager.courses.partials.form', ['action' => route('manager.courses.store'), 'method' => 'POST', 'course' => null])
</x-portal-layout>
