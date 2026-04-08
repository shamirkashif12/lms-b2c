<x-guest-layout>
    <h1 class="text-2xl font-bold mb-2">Verify your email</h1>
    <p class="mb-6 text-sm text-slate-500">Please click the verification link sent to your email before continuing.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">A new verification link has been sent.</div>
    @endif

    <div class="flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">@csrf <x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="btn-muted">{{ __('Log Out') }}</button></form>
    </div>
</x-guest-layout>
