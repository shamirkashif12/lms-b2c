<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">My Courses</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $courses->count() }} course{{ $courses->count() !== 1 ? 's' : '' }} published</p>
        </div>
        <a href="{{ route('manager.courses.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New Course
        </a>
    </div>

    @if($courses->isEmpty())
        <div class="surface-card flex flex-col items-center py-16 text-center" data-aos="fade-up">
            <svg class="h-16 w-16 text-slate-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <h3 class="text-lg font-semibold text-slate-700">No courses yet</h3>
            <p class="text-sm text-slate-400 mt-1 mb-4">Create your first course to start teaching.</p>
            <a href="{{ route('manager.courses.create') }}" class="btn-primary">Create First Course</a>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3" data-aos="fade-up">
            @foreach($courses as $course)
                <div class="surface-card card-hover p-0 overflow-hidden flex flex-col">
                    <div class="relative">
                        <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/640/360' }}"
                             class="h-40 w-full object-cover" alt="">
                        <div class="absolute top-3 left-3">
                            <span class="badge-indigo backdrop-blur">{{ $course->category->name }}</span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="badge bg-white/90 text-slate-700 backdrop-blur">{{ $course->difficulty_level ?: 'Beginner' }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col flex-1 p-5">
                        <h3 class="font-semibold text-slate-900 leading-snug">{{ $course->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1 mb-3">By {{ $course->lecturer_name ?: auth()->user()->name }}</p>

                        <div class="flex gap-4 text-xs text-slate-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                                </svg>
                                {{ $course->lectures->count() }} lectures
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $course->enrollments->count() }} students
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $course->duration ?: '8 weeks' }}
                            </span>
                        </div>

                        <div class="mt-auto flex items-center justify-between">
                            <span class="text-lg font-bold text-slate-900">PKR {{ number_format($course->price, 0) }}</span>
                            <div class="flex gap-2">
                                <a href="{{ route('manager.lectures.index', $course) }}"
                                   class="btn-muted !py-1.5 !px-3 text-xs">
                                    Lectures
                                </a>
                                <a href="{{ route('manager.courses.edit', $course) }}"
                                   class="btn-muted !py-1.5 !px-3 text-xs">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('manager.courses.destroy', $course) }}"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger !py-1.5 !px-3 text-xs">Del</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-portal-layout>
