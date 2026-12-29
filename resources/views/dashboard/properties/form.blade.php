@php
    use App\Enums\ListingType;
    use App\Enums\PropertyType;

    $editing = $property->exists;

    $listingValue = old('listing_type', $property->listing_type?->value ?? ListingType::Sale->value);
    $typeValue = old('property_type', $property->property_type?->value ?? PropertyType::Apartment->value);
    $statusValue = old('status', $property->status?->value ?? 'available');
    $cityValue = old('city_id', $property->city_id);
    $neighborhoodValue = old('neighborhood_id', $property->neighborhood_id);
    $selectedAmenities = old('amenities', $property->amenities ?? []);

    $amenityOptions = ['Parking', 'Swimming pool', 'Elevator', '24/7 security', 'Balcony', 'Terrace', 'Garden', 'Furnished', 'Air conditioning', 'Heating', 'Fibre internet', 'Concierge'];
@endphp

<x-layouts.dashboard :title="$editing ? __('Edit property') : __('Add property')">
    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('dashboard.properties.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-400 transition hover:text-ink-900">
                    <x-icon name="arrow-left" class="h-3.5 w-3.5 rtl:rotate-180" /> {{ __('Back to listings') }}
                </a>
                <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-ink-900">{{ $editing ? __('Edit listing') : __('Publish a new property') }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ $editing ? $property->reference.' · '.$property->title : __('Add photos, pricing and details — buyers will see it instantly.') }}</p>
            </div>
            @if ($editing && $property->status->value !== 'draft')
                <a href="{{ route('properties.show', $property) }}" class="btn-light btn-sm"><x-icon name="eye" class="h-4 w-4" /> {{ __('View listing') }}</a>
            @endif
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-danger-100 bg-danger-100/60 px-4 py-3">
                <p class="text-sm font-semibold text-danger-700">{{ __('Please fix the following:') }}</p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs text-danger-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing ? route('dashboard.properties.update', $property) : route('dashboard.properties.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            {{-- Photos --}}
            <section class="card-pad">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gold-200/70 text-gold-700"><x-icon name="image" class="h-4.5 w-4.5" /></span>
                    <div>
                        <h3 class="text-sm font-semibold text-ink-900">{{ __('Photos') }}</h3>
                        <p class="text-xs text-ink-400">{{ __('First photo becomes the cover. JPG, PNG or WebP · up to 5 MB each · max 20 per upload. All photos appear in the gallery.') }}</p>
                    </div>
                </div>

                @if ($editing && $property->images->isNotEmpty())
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($property->images as $image)
                            <div class="group relative overflow-hidden rounded-2xl border border-cream-200">
                                <img src="{{ $image->url() }}" alt="{{ __('Property photo') }}" class="aspect-[4/3] w-full object-cover">
                                @if ($image->is_primary)
                                    <span class="absolute start-2 top-2 rounded-full bg-gold-400 px-2 py-0.5 text-[9px] font-bold uppercase tracking-[0.1em] text-ink-900">{{ __('Cover') }}</span>
                                @endif
                                <div class="absolute inset-x-2 bottom-2 flex items-center justify-between gap-1.5 opacity-0 transition group-hover:opacity-100">
                                    @unless ($image->is_primary)
                                        <form method="POST" action="{{ route('dashboard.properties.images.primary', [$property, $image]) }}">
                                            @csrf
                                            <button type="submit" class="rounded-full bg-white/95 px-2 py-1 text-[9px] font-bold uppercase tracking-[0.08em] text-ink-700 shadow">{{ __('Set cover') }}</button>
                                        </form>
                                    @endunless
                                    <form method="POST" action="{{ route('dashboard.properties.images.destroy', [$property, $image]) }}" class="ms-auto" data-confirm="{{ __('Remove this photo?') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-7 w-7 place-items-center rounded-full bg-danger-500 text-white shadow"><x-icon name="trash" class="h-3.5 w-3.5" /></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <label class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-cream-300 bg-cream-50 px-6 py-8 text-center transition hover:border-gold-400 hover:bg-gold-100/30">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-ink-500 shadow-sm"><x-icon name="upload" class="h-5 w-5" /></span>
                    <span class="mt-3 text-sm font-semibold text-ink-800">{{ __('Click to upload photos') }}</span>
                    <span class="mt-0.5 text-xs text-ink-400">{{ __('Add several at once to build a gallery') }}</span>
                    <input type="file" name="images[]" accept="image/*" multiple class="sr-only" data-preview-input="#image-preview">
                </label>

                <div id="image-preview" class="mt-3 flex flex-wrap gap-2"></div>
                @error('images.*') <p class="mt-2 text-xs text-danger-500">{{ $message }}</p> @enderror
                @error('images') <p class="mt-2 text-xs text-danger-500">{{ $message }}</p> @enderror
            </section>

            {{-- Video --}}
            <section class="card-pad space-y-4">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gold-200/70 text-gold-700">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-ink-900">{{ __('Video (optional)') }}</h3>
                        <p class="text-xs text-ink-400">{{ __('Upload an MP4 or WebM video (max 50 MB) or paste a YouTube / Vimeo link. It appears in the gallery.') }}</p>
                    </div>
                </div>

                @if ($editing && $property->hasVideo())
                    <div class="overflow-hidden rounded-2xl border border-cream-200 bg-ink-950">
                        @if ($property->videoFileUrl())
                            <video class="aspect-video w-full" controls preload="metadata" poster="{{ $property->coverUrl() }}">
                                <source src="{{ $property->videoFileUrl() }}">
                            </video>
                        @else
                            <iframe class="aspect-video w-full" src="{{ $property->videoEmbedUrl() }}" title="{{ __('Property video') }}" loading="lazy" allowfullscreen></iframe>
                        @endif
                    </div>
                    <label class="flex items-center gap-2.5 text-sm font-medium text-danger-600">
                        <input type="checkbox" name="remove_video" value="1" class="h-4 w-4 rounded border-cream-300 text-danger-500 focus:ring-danger-400">
                        {{ __('Remove current video') }}
                    </label>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="video" class="label">{{ __('Upload video') }}</label>
                        <input id="video" name="video" type="file" accept="video/mp4,video/webm" class="input">
                        @error('video') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="video_url" class="label">{{ __('Or YouTube / Vimeo link') }}</label>
                        <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $property->video_url) }}" class="input" placeholder="https://www.youtube.com/watch?v=…">
                        @error('video_url') <p class="mt-1 text-xs text-danger-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- Basics --}}
            <section class="card-pad space-y-4">
                <h3 class="text-sm font-semibold text-ink-900">{{ __('Listing basics') }}</h3>

                <div>
                    <label for="title" class="label">{{ __('Title') }}</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $property->title) }}" required class="input" placeholder="{{ __('Sunny 3-bedroom apartment in Gauthier') }}">
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="listing_type" class="label">{{ __('Listing type') }}</label>
                        <select id="listing_type" name="listing_type" class="select">
                            @foreach (ListingType::cases() as $type)
                                <option value="{{ $type->value }}" @selected($listingValue === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="property_type" class="label">{{ __('Property type') }}</label>
                        <select id="property_type" name="property_type" class="select">
                            @foreach ($propertyTypes as $type)
                                <option value="{{ $type->value }}" @selected($typeValue === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="label">{{ __('Status') }}</label>
                        <select id="status" name="status" class="select">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($statusValue === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="label">{{ __('Description') }}</label>
                    <textarea id="description" name="description" rows="6" required class="textarea" placeholder="{{ __('Describe the property, the neighborhood, recent renovations, what makes it special…') }}">{{ old('description', $property->description) }}</textarea>
                </div>
            </section>

            {{-- Location --}}
            <section class="card-pad space-y-4">
                <h3 class="text-sm font-semibold text-ink-900">{{ __('Location') }}</h3>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="city_id" class="label">{{ __('City') }}</label>
                        <select id="city_id" name="city_id" class="select" required>
                            <option value="">{{ __('Select a city') }}</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected((int) $cityValue === $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="neighborhood_id" class="label">{{ __('Neighborhood (optional)') }}</label>
                        <select id="neighborhood_id" name="neighborhood_id" class="select">
                            <option value="">{{ __('Not specified') }}</option>
                            @foreach ($cities as $city)
                                @if ($city->neighborhoods->isNotEmpty())
                                    <optgroup label="{{ $city->name }}">
                                        @foreach ($city->neighborhoods as $neighborhood)
                                            <option value="{{ $neighborhood->id }}" @selected((int) $neighborhoodValue === $neighborhood->id)>{{ $neighborhood->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="address" class="label">{{ __('Street address') }}</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $property->address) }}" required class="input" placeholder="Rue Jean Jaurès, Gauthier">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="latitude" class="label">{{ __('Latitude (optional)') }}</label>
                        <input id="latitude" name="latitude" type="number" step="0.000001" value="{{ old('latitude', $property->latitude) }}" class="input" placeholder="33.5731">
                    </div>
                    <div>
                        <label for="longitude" class="label">{{ __('Longitude (optional)') }}</label>
                        <input id="longitude" name="longitude" type="number" step="0.000001" value="{{ old('longitude', $property->longitude) }}" class="input" placeholder="-7.5898">
                    </div>
                </div>
            </section>

            {{-- Details --}}
            <section class="card-pad space-y-4">
                <h3 class="text-sm font-semibold text-ink-900">{{ __('Price & dimensions') }}</h3>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="price" class="label">{{ __('Price (DH)') }}</label>
                        <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $property->price ? (int) $property->price : '') }}" required class="input" placeholder="1850000">
                    </div>
                    <div>
                        <label for="surface_area" class="label">{{ __('Surface (m²)') }}</label>
                        <input id="surface_area" name="surface_area" type="number" min="1" value="{{ old('surface_area', $property->surface_area) }}" required class="input" placeholder="120">
                    </div>
                    <div>
                        <label for="rooms" class="label">{{ __('Rooms') }}</label>
                        <input id="rooms" name="rooms" type="number" min="0" value="{{ old('rooms', $property->rooms ?? 1) }}" class="input">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label for="bedrooms" class="label">{{ __('Bedrooms') }}</label>
                        <input id="bedrooms" name="bedrooms" type="number" min="0" value="{{ old('bedrooms', $property->bedrooms ?? 0) }}" class="input">
                    </div>
                    <div>
                        <label for="bathrooms" class="label">{{ __('Bathrooms') }}</label>
                        <input id="bathrooms" name="bathrooms" type="number" min="0" value="{{ old('bathrooms', $property->bathrooms ?? 0) }}" class="input">
                    </div>
                    <div>
                        <label for="floor" class="label">{{ __('Floor (optional)') }}</label>
                        <input id="floor" name="floor" type="number" min="0" value="{{ old('floor', $property->floor) }}" class="input" placeholder="3">
                    </div>
                    <div>
                        <label for="year_built" class="label">{{ __('Year built (optional)') }}</label>
                        <input id="year_built" name="year_built" type="number" min="1900" max="{{ date('Y') + 2 }}" value="{{ old('year_built', $property->year_built) }}" class="input" placeholder="2018">
                    </div>
                </div>
            </section>

            {{-- Amenities --}}
            <section class="card-pad">
                <h3 class="text-sm font-semibold text-ink-900">{{ __('Amenities') }}</h3>
                <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($amenityOptions as $amenity)
                        <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-cream-200 px-3 py-2.5 text-xs font-medium text-ink-600 transition hover:border-gold-300 has-[:checked]:border-ink-900 has-[:checked]:bg-ink-900 has-[:checked]:text-white">
                            <input type="checkbox" name="amenities[]" value="{{ $amenity }}" class="h-3.5 w-3.5 rounded border-cream-300 text-gold-500 focus:ring-gold-400" @checked(in_array($amenity, $selectedAmenities, true))>
                            {{ __($amenity) }}
                        </label>
                    @endforeach
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-3">
                @if (auth()->user()->isAdmin())
                    <label class="flex items-center gap-2.5 text-sm font-medium text-ink-600">
                        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-cream-300 text-gold-500 focus:ring-gold-400" @checked(old('is_featured', $property->is_featured))>
                        {{ __('Feature this listing on the homepage') }}
                    </label>
                @else
                    <span></span>
                @endif

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('dashboard.properties.index') }}" class="btn-ghost">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn-gold"><x-icon name="check" class="h-4 w-4" /> {{ $editing ? __('Save changes') : __('Publish property') }}</button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
