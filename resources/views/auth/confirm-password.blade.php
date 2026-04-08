<x-guest-layout>
    <h1 class="text-2xl font-bold mb-2">Confirm password</h1>
    <p class="mb-6 text-sm text-slate-500">For security, enter your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex justify-end"><x-primary-button>{{ __('Confirm') }}</x-primary-button></div>
    </form>
</x-guest-layout>
