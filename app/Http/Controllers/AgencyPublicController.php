<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use Illuminate\View\View;

class AgencyPublicController extends Controller
{
    public function index(): View
    {
        $agencies = Agency::query()
            ->with('city')
            ->withCount(['properties' => fn ($query) => $query->visible()->available()])
            ->orderByDesc('is_verified')
            ->orderBy('name')
            ->paginate(9);

        return view('agencies.index', compact('agencies'));
    }

    public function show(Agency $agency): View
    {
        $agency->load(['city', 'owner', 'users']);

        $properties = $agency->properties()
            ->visible()
            ->available()
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->latest()
            ->paginate(9);

        $stats = [
            'listings' => $agency->properties()->visible()->count(),
            'members' => $agency->users()->count() + 1,
            'views' => $agency->properties()->sum('views_count'),
            'since' => $agency->created_at->format('Y'),
        ];

        return view('agencies.show', compact('agency', 'properties', 'stats'));
    }
}
