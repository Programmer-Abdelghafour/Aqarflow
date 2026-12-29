<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\City;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        $role = query_string($request, 'role');

        if (! in_array($role, [UserRole::User->value, UserRole::Owner->value, UserRole::Agency->value], true)) {
            $role = UserRole::User->value;
        }

        return view('auth.register', [
            'role' => $role,
            'cities' => City::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', Rule::in([UserRole::User->value, UserRole::Owner->value, UserRole::Agency->value])],
            'agency_name' => ['required_if:role,'.UserRole::Agency->value, 'nullable', 'string', 'max:120'],
            'agency_city_id' => ['nullable', 'integer', 'exists:cities,id'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        if ($user->isAgency()) {
            Agency::create([
                'user_id' => $user->id,
                'city_id' => $data['agency_city_id'] ?? null,
                'name' => $data['agency_name'],
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'],
            ]);
        }

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('verification.notice')
            ->with('success', __('Welcome to Aqarflow, :name! Please verify your email address to activate your account.', ['name' => $user->name]));
    }
}
