<x-guest-layout>
    <h2 class="text-2xl font-bold text-slate-900">Create your account</h2>
    <p class="mt-1 text-sm text-slate-500">Start your learning journey in minutes — it's free.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="name" class="field-label">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="field @error('name') border-rose-400 @enderror"
                   required autofocus autocomplete="name"
                   placeholder="Aisha Khan">
            <x-input-error :messages="$errors->get('name')" class="field-error" />
        </div>

        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="field @error('email') border-rose-400 @enderror"
                   required autocomplete="username"
                   placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="field-error" />
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" type="password" name="password"
                   class="field @error('password') border-rose-400 @enderror"
                   required autocomplete="new-password"
                   placeholder="Min. 8 characters">
            <x-input-error :messages="$errors->get('password')" class="field-error" />
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="field"
                   required autocomplete="new-password"
                   placeholder="Repeat your password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="field-error" />
        </div>

        <button type="submit" class="btn-primary w-full">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Create Free Account
        </button>

        <p class="text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">Sign in</a>
        </p>
    </form>
</x-guest-layout>
