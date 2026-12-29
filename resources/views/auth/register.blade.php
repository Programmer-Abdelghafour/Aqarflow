@php
    use App\Enums\UserRole;

    $selectedRole = old('role', $role);
@endphp

<x-layouts.auth
    :title="__('Create your account')"
    :subtitle="__('Join Morocco\'s modern real estate platform. Choose how you want to use Aqarflow.')">    <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
        @csrf

        <div>
            <span class="label">{{ __('I want to') }}</span>
            <div class="grid gap-2.5 sm:grid-cols-3">
                @foreach ([
                    UserRole::User->value => ['title' => __('Browse homes'), 'hint' => __('Save favorites & message sellers')],
                    UserRole::Owner->value => ['title' => __('List a property'), 'hint' => __('Manage my own listings')],
                    UserRole::Agency->value => ['title' => __('Run an agency'), 'hint' => __('Team, listings & branding')],
                ] as $value => $option)
                    <label class="role-option block cursor-pointer">
                        <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" data-role-input @checked($selectedRole === $value)>
                        <span class="flex h-full flex-col rounded-2xl border-2 border-cream-300 bg-white p-3.5 text-ink-900 transition duration-200 hover:border-ink-300 peer-checked:border-ink-900 peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-gold-400/40 dark:border-ink-700 dark:bg-ink-900 dark:text-ink-100 dark:hover:border-ink-500 dark:peer-checked:border-gold-400 dark:peer-checked:bg-gold-400 dark:peer-checked:text-ink-950">
                            <span class="text-xs font-bold">{{ $option['title'] }}</span>
                            <span class="mt-1 text-[10px] leading-4 opacity-70">{{ $option['hint'] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('role') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="label">{{ __('Full name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="input" placeholder="{{ __('Yasmine El Amrani') }}">
                @error('name') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="label">{{ __('Phone (optional)') }}</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input" placeholder="+212 6 00 00 00 00" dir="ltr">
            </div>
        </div>

        <div>
            <label for="email" class="label">{{ __('Email address') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input" placeholder="{{ __('you@example.com') }}">
            @error('email') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="label">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="input" placeholder="{{ __('Minimum 8 characters') }}">
                @error('password') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">{{ __('Confirm password') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input" placeholder="{{ __('Repeat your password') }}">
            </div>
        </div>

        <div data-agency-fields class="{{ $selectedRole === UserRole::Agency->value ? '' : 'hidden' }} space-y-4 rounded-2xl border border-gold-300 bg-gold-100/40 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold-700">{{ __('Agency details') }}</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="agency_name" class="label">{{ __('Agency name') }}</label>
                    <input id="agency_name" name="agency_name" type="text" value="{{ old('agency_name') }}" class="input" placeholder="Atlas Immo">
                    @error('agency_name') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="agency_city_id" class="label">{{ __('Main city') }}</label>
                    <select id="agency_city_id" name="agency_city_id" class="select">
                        <option value="">{{ __('Select a city') }}</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('agency_city_id') == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">{{ __('Create account') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}" class="font-semibold text-ink-900 underline-offset-4 hover:underline">{{ __('Log in') }}</a>
    </p>
</x-layouts.auth>
