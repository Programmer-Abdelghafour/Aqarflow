<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::query()
            ->with(['city', 'user'])
            ->when($request->string('q')->toString(), fn ($query, string $term) => $query
                ->where(fn ($query) => $query
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('reference', 'like', "%{$term}%")))
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->when($request->string('city')->toString(), fn ($query, string $city) => $query->where('city_id', $city))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.properties.index', [
            'properties' => $properties,
            'statuses' => PropertyStatus::cases(),
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(array_column(PropertyStatus::cases(), 'value'))],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $property->update($data);

        return back()->with('success', __('Property updated.'));
    }
}
