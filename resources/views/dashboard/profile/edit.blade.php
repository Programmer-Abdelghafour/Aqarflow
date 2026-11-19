<x-layouts.dashboard :title="__('Profile settings')">
    <div class="mx-auto max-w-3xl space-y-5">
        <div>
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Profile settings') }}</h2>
            <p class="mt-1 text-sm text-ink-500">{{ __('Keep your contact details current so buyers can reach you.') }}</p>
        </div>

        <form method="POST" action="{{ route('dashboard.profile.update') }}" enctype="multipart/form-data" class="card-pad space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-center gap-4">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover ring-4 ring-cream-200">
                <div>
                    <label for="avatar" class="btn-light btn-sm cursor-pointer"><x-icon name="upload" class="h-3.5 w-3.5" /> {{ __('Change photo') }}</label>
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="sr-only">
                    <p class="mt-1.5 text-[11px] text-ink-400">{{ __('JPG or PNG, max 2 MB.') }}</p>
                    @error('avatar') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="label">{{ __('Full name') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input">
                    @error('name') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="label">{{ __('Phone') }}</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" class="input" placeholder="+212 6 00 00 00 00">
                </div>
            </div>

            <div>
                <label for="email" class="label">{{ __('Email address') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input">
                @error('email') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="bio" class="label">{{ __('Bio') }}</label>
                <textarea id="bio" name="bio" rows="3" class="textarea" placeholder="{{ __('A few words about you or your agency…') }}">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="flex items-center justify-between border-t border-cream-200 pt-4">
                <span class="inline-flex items-center gap-2 text-xs text-ink-400"><x-icon name="shield" class="h-4 w-4" /> {{ __('Role:') }} <span class="font-semibold text-ink-700">{{ $user->role->label() }}</span></span>
                <button type="submit" class="btn-gold">{{ __('Save profile') }}</button>
            </div>
        </form>

        <form method="POST" action="{{ route('dashboard.profile.password') }}" class="card-pad space-y-4">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-sm font-semibold text-ink-900">{{ __('Change password') }}</h3>
                <p class="mt-0.5 text-xs text-ink-400">{{ __('Use at least 8 characters. You will stay logged in on this device.') }}</p>
            </div>

            @if (session('status'))
                <p class="text-xs font-semibold text-success-700">{{ session('status') }}</p>
            @endif

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="current_password" class="label">{{ __('Current password') }}</label>
                    <input id="current_password" name="current_password" type="password" required class="input">
                    @error('current_password') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new_password" class="label">{{ __('New password') }}</label>
                    <input id="new_password" name="password" type="password" required class="input">
                    @error('password') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new_password_confirmation" class="label">{{ __('Confirm new password') }}</label>
                    <input id="new_password_confirmation" name="password_confirmation" type="password" required class="input">
                </div>
            </div>

            <div class="flex justify-end border-t border-cream-200 pt-4">
                <button type="submit" class="btn-primary">{{ __('Update password') }}</button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
