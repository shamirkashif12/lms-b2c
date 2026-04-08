<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800">Profile Settings</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="surface-card">
            <div class="max-w-2xl">@include('profile.partials.update-profile-information-form')</div>
        </div>

        <div class="surface-card">
            <div class="max-w-2xl">@include('profile.partials.update-password-form')</div>
        </div>

        <div class="surface-card">
            <div class="max-w-2xl">@include('profile.partials.delete-user-form')</div>
        </div>
    </div>
</x-app-layout>
