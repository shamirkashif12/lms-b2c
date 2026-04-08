<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">Edit Lecture</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $lecture->title }}</p>
        </div>
        <a href="{{ route('manager.lectures.index', $course) }}" class="btn-muted">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>

    @include('manager.lectures.partials.form', ['action' => route('manager.lectures.update', [$course, $lecture]), 'method' => 'PUT', 'lecture' => $lecture])
</x-portal-layout>
