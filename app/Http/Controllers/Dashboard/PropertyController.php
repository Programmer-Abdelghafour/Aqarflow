<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = $this->scopedQuery($request)
            ->with(['city', 'neighborhood', 'images'])
            ->when(query_string($request, 'status'), fn (Builder $query, string $status) => $query->where('status', $status))
            ->when(query_string($request, 'q'), fn (Builder $query, string $term) => $query->where('title', 'like', "%{$term}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.properties.index', [
            'properties' => $properties,
            'statuses' => PropertyStatus::cases(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->canPublishMoreProperties()) {
            return redirect()
                ->route('dashboard.subscription.index')
                ->with('error', __('You have reached your listing limit. Upgrade your plan to publish more properties.'));
        }

        return view('dashboard.properties.form', [
            'property' => new Property(['currency' => 'MAD', 'status' => PropertyStatus::Available]),
            'cities' => City::query()->with('neighborhoods')->orderBy('name')->get(),
            'propertyTypes' => PropertyType::cases(),
            'statuses' => PropertyStatus::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()->canPublishMoreProperties()) {
            return redirect()
                ->route('dashboard.subscription.index')
                ->with('error', __('You have reached your listing limit. Upgrade your plan to publish more properties.'));
        }

        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['agency_id'] = $request->user()->currentAgency()?->id;
        $data['currency'] = 'MAD';

        $city = City::findOrFail($data['city_id']);
        $data['latitude'] ??= $city->latitude;
        $data['longitude'] ??= $city->longitude;

        $property = Property::create($data);

        $this->storeImages($property, $request->file('images', []));
        $this->storeVideo($property, $request);

        return redirect()
            ->route('dashboard.properties.index')
            ->with('success', __('Property ":title" has been published.', ['title' => $property->title]));
    }

    public function edit(Request $request, Property $property): View
    {
        $this->authorizeProperty($request, $property);

        return view('dashboard.properties.form', [
            'property' => $property->load('images'),
            'cities' => City::query()->with('neighborhoods')->orderBy('name')->get(),
            'propertyTypes' => PropertyType::cases(),
            'statuses' => PropertyStatus::cases(),
        ]);
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        $data = $this->validated($request);

        if (! $request->user()->isAdmin()) {
            $data['is_featured'] = $property->is_featured;
        }

        $property->update($data);

        $this->storeImages($property, $request->file('images', []));
        $this->storeVideo($property, $request);

        return redirect()
            ->route('dashboard.properties.edit', $property)
            ->with('success', __('Property updated.'));
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        foreach ($property->images as $image) {
            $this->deleteImageFile($image);
        }

        $this->deleteVideoFile($property);

        $property->delete();

        return redirect()
            ->route('dashboard.properties.index')
            ->with('success', __('Property deleted.'));
    }

    public function destroyImage(Request $request, Property $property, PropertyImage $image): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        abort_unless($image->property_id === $property->id, 404);

        $this->deleteImageFile($image);

        if ($image->is_primary) {
            $property->images()->first()?->update(['is_primary' => true]);
        }

        return back()->with('success', __('Image removed.'));
    }

    public function makePrimary(Request $request, Property $property, PropertyImage $image): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        abort_unless($image->property_id === $property->id, 404);

        $property->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', __('Cover image updated.'));
    }

    private function scopedQuery(Request $request): Builder
    {
        $user = $request->user();
        $agency = $user->currentAgency();

        return Property::query()->where(function (Builder $query) use ($user, $agency) {
            $query->where('user_id', $user->id);

            if ($agency) {
                $query->orWhere('agency_id', $agency->id);
            }
        });
    }

    private function authorizeProperty(Request $request, Property $property): void
    {
        abort_unless(
            $request->user()->isAdmin() || $property->isMine($request->user()),
            403
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'min:20'],
            'listing_type' => ['required', Rule::in(['sale', 'rent'])],
            'property_type' => ['required', Rule::in(array_column(PropertyType::cases(), 'value'))],
            'status' => ['required', Rule::in(array_column(PropertyStatus::cases(), 'value'))],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'neighborhood_id' => ['nullable', 'integer', Rule::exists('neighborhoods', 'id')->where('city_id', $request->integer('city_id'))],
            'price' => ['required', 'numeric', 'min:0'],
            'surface_area' => ['required', 'integer', 'min:1', 'max:100000'],
            'rooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'floor' => ['nullable', 'integer', 'min:0', 'max:100'],
            'year_built' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 2)],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'video_url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail) {
                if (filled($value) && Property::embedUrlFor((string) $value) === null) {
                    $fail(__('Only YouTube or Vimeo video links are accepted.'));
                }
            }],
            'remove_video' => ['nullable', 'boolean'],
        ]);

        $data['amenities'] = $data['amenities'] ?? [];
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['images'], $data['video'], $data['video_url'], $data['remove_video']);

        return $data;
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeImages(Property $property, array $files): void
    {
        foreach ($files as $index => $file) {
            $path = $file->store('uploads/properties', 'public');

            $property->images()->create([
                'path' => 'storage/'.$path,
                'is_primary' => $property->images()->count() === 0 && $index === 0,
                'sort_order' => (int) $property->images()->max('sort_order') + 1,
            ]);
        }
    }

    private function storeVideo(Property $property, Request $request): void
    {
        if ($request->boolean('remove_video')) {
            $this->deleteVideoFile($property);
            $property->update(['video_path' => null, 'video_url' => null]);

            return;
        }

        if ($request->hasFile('video')) {
            $this->deleteVideoFile($property);
            $path = $request->file('video')->store('uploads/properties/videos', 'public');
            $property->update(['video_path' => 'storage/'.$path, 'video_url' => null]);

            return;
        }

        if ($request->filled('video_url')) {
            $this->deleteVideoFile($property);
            $property->update(['video_path' => null, 'video_url' => trim((string) $request->input('video_url'))]);
        }
    }

    private function deleteVideoFile(Property $property): void
    {
        if (blank($property->video_path) || str_starts_with($property->video_path, 'http')) {
            return;
        }

        $relative = str_replace('storage/', '', $property->video_path);

        if (Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }

    private function deleteImageFile(PropertyImage $image): void
    {
        $relative = str_replace('storage/', '', $image->path);

        if (! str_starts_with($image->path, 'http') && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }

        $image->delete();
    }
}
