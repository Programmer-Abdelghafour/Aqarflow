<x-layouts.auth :title="__('Verify your email address')" :subtitle="__('One last step before exploring Aqarflow.')">
    <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-[0_20px_45px_-32px_rgba(15,25,34,0.45)]">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gold-200/70 text-gold-700">
            <x-icon name="mail" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-sm leading-6 text-ink-600">
            {{ __('We sent a verification link to :email. Open it to activate your account.', ['email' => auth()->user()->email]) }}
        </p>
        <p class="mt-2 text-sm leading-6 text-ink-500">
            {{ __("Didn't receive it? Check your spam folder or request a new link.") }}
        </p>

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button type="submit" class="btn-gold w-full">
                <x-icon name="mail" class="h-4 w-4" /> {{ __('Resend verification email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
            @csrf
            <button type="submit" class="btn-ghost w-full">{{ __('Log out') }}</button>
        </form>
    </div>
</x-layouts.auth>
