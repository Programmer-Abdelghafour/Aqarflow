<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyController extends Controller
{
    public function index(Request $request): View
    {
        $agencies = Agency::query()
            ->with('city')
            ->withCount('properties')
            ->when($request->string('q')->toString(), fn ($query, string $term) => $query->where('name', 'like', "%{$term}%"))
            ->orderByDesc('is_verified')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.agencies.index', compact('agencies'));
    }

    public function toggleVerification(Request $request, Agency $agency): RedirectResponse
    {
        $agency->update(['is_verified' => ! $agency->is_verified]);

        return back()->with('success', $agency->name.' is '.($agency->is_verified ? 'now verified.' : 'no longer verified.'));
    }
}
