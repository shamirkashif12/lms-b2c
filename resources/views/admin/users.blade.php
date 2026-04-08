<x-portal-layout>

    <div class="page-header">
        <div>
            <h1 class="section-title">User Management</h1>
            <p class="mt-1 text-sm text-slate-500">Create and manage platform users by role.</p>
        </div>
    </div>

    {{-- Create user form --}}
    <div class="surface-card mb-8" data-aos="fade-up">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Create New User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @csrf
            <div>
                <label class="field-label">Full Name</label>
                <input name="name" class="field" placeholder="Aisha Khan" required>
            </div>
            <div>
                <label class="field-label">Email</label>
                <input type="email" name="email" class="field" placeholder="user@example.com" required>
            </div>
            <div>
                <label class="field-label">Password</label>
                <input type="password" name="password" class="field" placeholder="Min 8 chars" required>
            </div>
            <div>
                <label class="field-label">Role</label>
                <select name="role" class="field" required>
                    <option value="manager">Manager</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="btn-primary w-full">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create
                </button>
            </div>
        </form>
    </div>

    {{-- Users lists --}}
    <div class="grid gap-6 lg:grid-cols-2" data-aos="fade-up" data-aos-delay="100">

        {{-- Managers --}}
        <div class="surface-card">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-semibold text-slate-900">Managers</h2>
                    <span class="badge-cyan">{{ $managers->count() }}</span>
                </div>
            </div>
            <div class="space-y-1">
                @forelse($managers as $user)
                    <div class="flex items-center justify-between rounded-xl px-3 py-3 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3">
                            @php $init = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join(''); @endphp
                            <div class="avatar h-9 w-9 text-xs shrink-0">{{ $init }}</div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn-icon text-rose-400 hover:text-rose-600 hover:bg-rose-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center py-8 text-center">
                        <svg class="h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-sm text-slate-400">No managers yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Students --}}
        <div class="surface-card">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-semibold text-slate-900">Students</h2>
                    <span class="badge-emerald">{{ $students->count() }}</span>
                </div>
            </div>
            <div class="space-y-1 max-h-96 overflow-y-auto pr-1 scrollbar-hide">
                @forelse($students as $user)
                    <div class="flex items-center justify-between rounded-xl px-3 py-3 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3">
                            @php $init = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join(''); @endphp
                            <div class="avatar h-9 w-9 text-xs shrink-0">{{ $init }}</div>
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn-icon text-rose-400 hover:text-rose-600 hover:bg-rose-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center py-8 text-center">
                        <svg class="h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <p class="text-sm text-slate-400">No students yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-portal-layout>
