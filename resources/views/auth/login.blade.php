<x-guest-layout>
    <h2 class="text-2xl font-bold text-slate-900">Welcome back</h2>
    <p class="mt-1 text-sm text-slate-500">Sign in to continue your learning journey.</p>

    <x-auth-session-status class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="field @error('email') border-rose-400 @enderror"
                   required autofocus autocomplete="username"
                   placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="field-error" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="field-label mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-indigo-600 hover:underline" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   class="field @error('password') border-rose-400 @enderror"
                   required autocomplete="current-password"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="field-error" />
        </div>

        <div class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember"
                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <label for="remember_me" class="text-sm text-slate-600">Remember me for 30 days</label>
        </div>

        <button type="submit" class="btn-primary w-full">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/>
            </svg>
            Sign In
        </button>

        <p class="text-center text-sm text-slate-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Create one free</a>
        </p>
    </form>
</x-guest-layout>
