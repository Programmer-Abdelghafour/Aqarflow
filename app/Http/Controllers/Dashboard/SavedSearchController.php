<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SavedSearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedSearchController extends Controller
{
    public function index(Request $request): View
    {
        $searches = $request->user()
            ->savedSearches()
            ->latest()
            ->get()
            ->each(fn (SavedSearch $search) => $search->matches_count = $search->matches()->count());

        return view('dashboard.searches.index', compact('searches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
            'filters' => ['required', 'array'],
            'filters.*' => ['nullable', 'string', 'max:120'],
        ]);

        $filters = collect($data['filters'])
            ->only(['q', 'city', 'type', 'listing', 'min_price', 'max_price', 'rooms', 'min_area'])
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->map(fn ($value) => (string) $value)
            ->all();

        if ($filters === []) {
            return back()->with('error', __('Choose at least one filter before saving your search.'));
        }

        $request->user()->savedSearches()->create([
            'name' => trim($data['name'] ?? '') ?: SavedSearch::suggestName($filters),
            'filters' => $filters,
        ]);

        return back()->with('success', __('Search saved. We will notify you when new listings match.'));
    }

    public function destroy(Request $request, SavedSearch $savedSearch): RedirectResponse
    {
        abort_unless($savedSearch->user_id === $request->user()->id, 403);

        $savedSearch->delete();

        return back()->with('success', __('Saved search removed.'));
    }
}
