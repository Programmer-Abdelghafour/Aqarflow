<?php

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\City;
use App\Models\User;

test('guests are redirected from the dashboard to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('users can log in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'owner@example.ma']);

    $this->post('/login', [
        'email' => 'owner@example.ma',
        'password' => 'password',
    ])->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

test('login fails with wrong credentials', function () {
    User::factory()->create(['email' => 'owner@example.ma']);

    $this->post('/login', [
        'email' => 'owner@example.ma',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a regular user cannot open the property management area', function () {
    $user = User::factory()->create(['role' => UserRole::User]);

    $this->actingAs($user)->get('/dashboard/properties')->assertForbidden();
    $this->actingAs($user)->get('/dashboard/subscription')->assertForbidden();
});

test('an owner cannot open admin pages', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)->get('/admin')->assertForbidden();
    $this->actingAs($owner)->get('/admin/users')->assertForbidden();
});

test('an administrator can open admin pages', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($admin)->get('/admin/users')->assertOk();
    $this->actingAs($admin)->get('/admin/properties')->assertOk();
    $this->actingAs($admin)->get('/admin/agencies')->assertOk();
    $this->actingAs($admin)->get('/admin/plans')->assertOk();
});

test('registering as an agency creates the agency record', function () {
    $city = City::factory()->create();

    $this->post('/register', [
        'name' => 'Yassine Bennani',
        'email' => 'yassine@example.ma',
        'phone' => '+212 611 111 111',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'agency',
        'agency_name' => 'Bennani Immobilier',
        'agency_city_id' => $city->id,
    ])->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'yassine@example.ma')->firstOrFail();

    expect($user->role)->toBe(UserRole::Agency);
    expect(Agency::where('user_id', $user->id)->where('name', 'Bennani Immobilier')->exists())->toBeTrue();
});
