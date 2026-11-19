<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('properties')
            ->when($request->string('q')->toString(), function ($query, string $term) {
                $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%"));
            })
            ->when($request->string('role')->toString(), fn ($query, string $role) => $query->where('role', $role))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $roleCounts = collect(UserRole::cases())->mapWithKeys(fn (UserRole $role) => [
            $role->value => User::query()->where('role', $role->value)->count(),
        ]);

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'roleCounts' => $roleCounts,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== UserRole::Admin->value) {
            return back()->with('error', __('You cannot remove your own administrator role.'));
        }

        $user->update($data);

        return back()->with('success', $user->name.' is now '.$user->role->label().'.');
    }
}
