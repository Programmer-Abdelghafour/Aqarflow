<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $agency = $request->user()->currentAgency();

        if (! $agency) {
            return redirect()->route('dashboard.index')->with('error', __('You are not attached to an agency yet.'));
        }

        return view('dashboard.agency.edit', [
            'agency' => $agency->load(['city', 'owner']),
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $agency = $this->ownedAgency($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'url', 'max:200'],
            'address' => ['nullable', 'string', 'max:255'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/'.$request->file('logo')->store('uploads/agencies', 'public');
        } else {
            unset($data['logo']);
        }

        $agency->update($data);

        return back()->with('success', __('Agency profile updated.'));
    }

    public function team(Request $request): View|RedirectResponse
    {
        $agency = $request->user()->currentAgency();

        if (! $agency) {
            return redirect()->route('dashboard.index')->with('error', __('You are not attached to an agency yet.'));
        }

        return view('dashboard.agency.team', [
            'agency' => $agency->load(['owner', 'members.user']),
            'members' => $agency->users()->withPivot('position')->get(),
        ]);
    }

    public function storeMember(Request $request): RedirectResponse
    {
        $agency = $this->ownedAgency($request);

        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'position' => ['nullable', 'string', 'max:80'],
        ]);

        $user = User::query()->where('email', $data['email'])->firstOrFail();

        if ($user->id === $agency->user_id) {
            return back()->with('error', __('This user already owns the agency.'));
        }

        if ($agency->users()->whereKey($user->id)->exists()) {
            return back()->with('error', __('This user is already part of your team.'));
        }

        $agency->users()->attach($user->id, [
            'position' => $data['position'] ?? 'Agent',
        ]);

        return back()->with('success', $user->name.' joined your team.');
    }

    public function destroyMember(Request $request, User $user): RedirectResponse
    {
        $agency = $this->ownedAgency($request);

        $agency->users()->detach($user->id);

        return back()->with('success', $user->name.' was removed from your team.');
    }

    private function ownedAgency(Request $request): Agency
    {
        $agency = $request->user()->currentAgency();

        abort_unless($agency !== null && $agency->user_id === $request->user()->id, 403);

        return $agency;
    }
}
