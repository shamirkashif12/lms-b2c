<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800">Dashboard</h2>
    </x-slot>

    <div class="surface-card">
        <h3 class="text-lg font-semibold">Welcome to LMS Pro</h3>
        <p class="mt-2 text-slate-600">Your account is active. Use the dashboard to manage courses, track learning progress, and explore content.</p>
        <a href="{{ route('courses.index') }}" class="btn-primary mt-4">Browse Courses</a>
    </div>
</x-app-layout>
