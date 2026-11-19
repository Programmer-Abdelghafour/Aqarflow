<?php

namespace App\Http\Controllers;

use App\Enums\PropertyType;
use App\Models\Agency;
use App\Models\City;
use App\Models\Plan;
use App\Models\Property;
use App\Models\PropertyView;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $relations = ['city', 'neighborhood', 'images', 'agency'];

        $featured = Property::query()
            ->visible()
            ->available()
            ->where('is_featured', true)
            ->with($relations)
            ->latest()
            ->take(6)
            ->get();

        $latest = Property::query()
            ->visible()
            ->available()
            ->with($relations)
            ->latest()
            ->take(6)
            ->get();

        $cities = City::query()
            ->withCount(['properties' => fn ($query) => $query->visible()->available()])
            ->orderByDesc('properties_count')
            ->take(6)
            ->get();

        $agencies = Agency::query()
            ->with('city')
            ->withCount(['properties' => fn ($query) => $query->visible()->available()])
            ->orderByDesc('is_verified')
            ->take(4)
            ->get();

        $types = collect(PropertyType::cases())->map(fn (PropertyType $type) => [
            'type' => $type,
            'count' => Property::query()
                ->visible()
                ->available()
                ->where('property_type', $type->value)
                ->count(),
        ]);

        $stats = [
            'properties' => Property::query()->visible()->count(),
            'cities' => City::query()->count(),
            'agencies' => Agency::query()->count(),
            'views' => PropertyView::query()->count(),
        ];

        $plans = Plan::query()->orderBy('sort_order')->get();

        return view('home', compact('featured', 'latest', 'cities', 'agencies', 'types', 'stats', 'plans'));
    }
}
