@php
    $canEdit = $agency->user_id === auth()->id();
@endphp

<x-layouts.dashboard :title="__('Agency profile')">
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">{{ __('Agency profile') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ __('This is what buyers see on your public agency page.') }}</p>
            </div>
            <a href="{{ route('agencies.show', $agency) }}" class="btn-light btn-sm"><x-icon name="eye" class="h-4 w-4" /> {{ __('View public page') }}</a>
        </div>

        @unless ($canEdit)
            <div class="rounded-2xl border border-gold-300 bg-gold-100/50 px-4 py-3 text-xs text-ink-600">
                {{ __('Only the agency owner can edit this profile. You are viewing it as a team member.') }}
            </div>
        @endunless

        <form method="POST" action="{{ route('dashboard.agency.update') }}" enctype="multipart/form-data" class="card-pad space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-center gap-4">
                <img src="{{ $agency->logoUrl() }}" alt="{{ $agency->name }}" class="h-16 w-16 rounded-2xl object-cover ring-4 ring-cream-200">
                <div>
                    <label for="logo" class="btn-light btn-sm cursor-pointer"><x-icon name="upload" class="h-3.5 w-3.5" /> {{ __('Upload logo') }}</label>
                    <input id="logo" name="logo" type="file" accept="image/*" class="sr-only" @disabled(! $canEdit)>
                    <p class="mt-1.5 text-[11px] text-ink-400">{{ __('Square logo works best. Max 2 MB.') }}</p>
                    @error('logo') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>

                <div class="ms-auto text-end">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-ink-400">{{ __('Verification') }}</p>
                    @if ($agency->is_verified)
                        <span class="badge-green mt-1"><x-icon name="verified" class="h-3 w-3" /> {{ __('Verified agency') }}</span>
                    @else
                        <span class="badge-slate mt-1">{{ __('Awaiting review') }}</span>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="label">{{ __('Agency name') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $agency->name) }}" required class="input" @disabled(! $canEdit)>
                    @error('name') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="city_id" class="label">{{ __('Main city') }}</label>
                    <select id="city_id" name="city_id" class="select" @disabled(! $canEdit)>
                        <option value="">{{ __('Not specified') }}</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected((int) old('city_id', $agency->city_id) === $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="label">{{ __('About the agency') }}</label>
                <textarea id="description" name="description" rows="4" class="textarea" placeholder="{{ __('Tell buyers about your experience, specialties and neighborhoods you cover…') }}" @disabled(! $canEdit)>{{ old('description', $agency->description) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="phone" class="label">{{ __('Phone') }}</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $agency->phone) }}" class="input" @disabled(! $canEdit)>
                </div>
                <div>
                    <label for="email" class="label">{{ __('Email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $agency->email) }}" class="input" @disabled(! $canEdit)>
                </div>
                <div>
                    <label for="website" class="label">{{ __('Website') }}</label>
                    <input id="website" name="website" type="url" value="{{ old('website', $agency->website) }}" class="input" placeholder="https://" @disabled(! $canEdit)>
                    @error('website') <p class="mt-1.5 text-xs text-danger-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="address" class="label">{{ __('Office address') }}</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $agency->address) }}" class="input" @disabled(! $canEdit)>
                </div>
            </div>

            @if ($canEdit)
                <div class="flex justify-end border-t border-cream-200 pt-4">
                    <button type="submit" class="btn-gold">{{ __('Save agency profile') }}</button>
                </div>
            @endif
        </form>
    </div>
</x-layouts.dashboard>
