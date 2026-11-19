@php
    use App\Enums\UserRole;
@endphp

<x-layouts.auth :title="__('Log in')" :subtitle="__('Access your dashboard, saved properties and conversations.')">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="label">{{ __('Email address') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="input" placeholder="{{ __('you@example.com') }}">
            @error('email') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="label">{{ __('Password') }}</label>
                <span class="mb-1.5 text-[11px] text-ink-400">{{ __('Demo password:') }} <span class="font-semibold text-ink-600">password</span></span>
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="input" placeholder="••••••••">
            @error('password') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm text-ink-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-cream-300 text-ink-900 focus:ring-gold-400">
            {{ __('Remember me on this device') }}
        </label>

        <button type="submit" class="btn-primary w-full">{{ __('Log in') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500">
        {{ __('New to Aqarflow?') }}
        <a href="{{ route('register') }}" class="font-semibold text-ink-900 underline-offset-4 hover:underline">{{ __('Create an account') }}</a>
    </p>

    <div class="mt-8 rounded-2xl border border-cream-200 bg-cream-100/70 p-4">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-500">{{ __('Demo accounts') }}</p>
        <div class="mt-3 space-y-2 text-xs text-ink-600">
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium text-ink-800">{{ UserRole::Admin->label() }}</span>
                <span class="font-mono text-[11px]" dir="ltr">admin@aqarflow.ma</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium text-ink-800">{{ UserRole::Agency->label() }}</span>
                <span class="font-mono text-[11px]" dir="ltr">agence@aqarflow.ma</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium text-ink-800">{{ UserRole::Owner->label() }}</span>
                <span class="font-mono text-[11px]" dir="ltr">owner@aqarflow.ma</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium text-ink-800">{{ UserRole::User->label() }}</span>
                <span class="font-mono text-[11px]" dir="ltr">user@aqarflow.ma</span>
            </div>
        </div>
    </div>
</x-layouts.auth>
