<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = $request->user()
            ->favorites()
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->latest('favorites.created_at')
            ->paginate(9);

        return view('dashboard.favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, Property $property): RedirectResponse
    {
        $user = $request->user();

        abort_if($property->status === PropertyStatus::Draft && ! $user->isAdmin() && ! $property->isMine($user), 404);

        $removed = $user->favorites()->detach($property->id);

        if ($removed === 0) {
            $user->favorites()->attach($property->id);

            return back()->with('success', __('Added to your saved properties.'));
        }

        return back()->with('success', __('Removed from your saved properties.'));
    }
}
