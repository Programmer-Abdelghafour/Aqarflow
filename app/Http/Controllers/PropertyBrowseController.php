<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\City;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\PropertyView;
use App\Notifications\NewInquiryReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PropertyBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = collect($request->only(['q', 'city', 'type', 'listing', 'min_price', 'max_price', 'rooms', 'min_area']))
            ->filter(fn ($value) => is_scalar($value))
            ->map(fn ($value) => (string) $value)
            ->all();
        $sort = query_string($request, 'sort');

        $properties = Property::query()
            ->visible()
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->filter($filters)
            ->sort($sort)
            ->paginate(9)
            ->withQueryString();

        $cities = City::query()->orderBy('name')->get();
        $selectedCity = $cities->firstWhere('slug', $filters['city'] ?? null);

        $mapMarkers = $this->mapMarkers(
            Property::query()
                ->visible()
                ->with(['city', 'neighborhood', 'images'])
                ->filter($filters)
                ->take(100)
                ->get()
        );

        return view('properties.index', [
            'properties' => $properties,
            'cities' => $cities,
            'types' => PropertyType::cases(),
            'filters' => $filters,
            'sort' => $sort,
            'saleCount' => Property::query()->visible()->available()->where('listing_type', ListingType::Sale->value)->count(),
            'rentCount' => Property::query()->visible()->available()->where('listing_type', ListingType::Rent->value)->count(),
            'mapMarkers' => $mapMarkers,
            'mapCenter' => $selectedCity ? ['lat' => (float) $selectedCity->latitude, 'lng' => (float) $selectedCity->longitude] : null,
            'mapZoom' => $selectedCity ? 12 : 5,
        ]);
    }

    public function show(Request $request, Property $property): View
    {
        $user = $request->user();

        if ($property->status === PropertyStatus::Draft && ! $user?->isAdmin() && ! ($user && $property->isMine($user))) {
            abort(404);
        }

        $property->load(['city', 'neighborhood', 'images', 'user', 'agency', 'primaryImage']);

        $viewKey = 'viewed.property.'.$property->id;

        if (! session()->has($viewKey)) {
            PropertyView::create([
                'property_id' => $property->id,
                'user_id' => $request->user()?->id,
                'ip' => $request->ip(),
                'viewed_at' => now(),
            ]);

            $property->increment('views_count');
            session()->put($viewKey, true);
        }

        $similar = Property::query()
            ->visible()
            ->available()
            ->where('city_id', $property->city_id)
            ->whereKeyNot($property->id)
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->latest()
            ->take(3)
            ->get();

        $point = $property->mapCoordinates();

        return view('properties.show', [
            'property' => $property,
            'similar' => $similar,
            'mapMarkers' => $this->mapMarkers(collect([$property])),
            'mapCenter' => $point ? ['lat' => $point[0], 'lng' => $point[1]] : null,
            'mapZoom' => $point ? 14 : 5,
        ]);
    }

    public function inquire(Request $request, Property $property): RedirectResponse
    {
        $user = $request->user();

        if ($property->status === PropertyStatus::Draft && ! $user?->isAdmin() && ! ($user && $property->isMine($user))) {
            abort(404);
        }

        if ($user && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('status', __('Please verify your email address before contacting owners.'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $inquiry = Inquiry::create([
            'property_id' => $property->id,
            'sender_id' => $request->user()?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);

        if ($property->user_id !== $request->user()?->id) {
            $property->user->notify(new NewInquiryReceived($inquiry->load('property')));
        }

        return back()->with('success', __('Your inquiry has been sent. The owner will contact you shortly.'));
    }

    /**
     * @param  Collection<int, Property>  $properties
     * @return array<int, array<string, mixed>>
     */
    private function mapMarkers(Collection $properties): array
    {
        return $properties
            ->map(function (Property $property) {
                $point = $property->mapCoordinates();

                if (! $point) {
                    return null;
                }

                return [
                    'lat' => $point[0],
                    'lng' => $point[1],
                    'price' => money($property->price, true),
                    'title' => $property->title,
                    'location' => $property->locationLabel(),
                    'url' => route('properties.show', $property),
                    'image' => $property->coverUrl(),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
