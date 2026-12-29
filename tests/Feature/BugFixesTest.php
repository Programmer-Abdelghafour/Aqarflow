<?php

use App\Enums\PropertyStatus;
use App\Enums\SubscriptionStatus;
use App\Models\Agency;
use App\Models\City;
use App\Models\Neighborhood;
use App\Models\Plan;
use App\Models\Property;
use App\Models\Subscription;
use App\Models\User;

test('array query parameters do not crash public and dashboard pages', function () {
    $this->get('/properties?type[]=x')->assertOk();
    $this->get('/properties?q[]=x&sort[]=x&city[]=x&listing[]=x')->assertOk();
    $this->get('/register?role[]=x')->assertOk();

    $owner = User::factory()->owner()->create();
    $this->actingAs($owner)->get('/dashboard/properties?status[]=x&q[]=x')->assertOk();
    $this->actingAs($owner)->get('/dashboard/inquiries?status[]=x')->assertOk();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/admin/users?q[]=x&role[]=x')->assertOk();
    $this->actingAs($admin)->get('/admin/properties?q[]=x&status[]=x&city[]=x')->assertOk();
    $this->actingAs($admin)->get('/admin/agencies?q[]=x')->assertOk();
    $this->actingAs($admin)->get('/admin/subscriptions?status[]=x')->assertOk();
});

test('updating profile without a new photo keeps the existing avatar', function () {
    $user = User::factory()->create(['avatar' => 'storage/uploads/avatars/me.jpg']);

    $this->actingAs($user)->put(route('dashboard.profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'phone' => $user->phone,
        'bio' => 'Updated bio',
        'avatar' => null,
    ])->assertRedirect();

    expect($user->fresh()->avatar)->toBe('storage/uploads/avatars/me.jpg');
});

test('updating agency without a new logo keeps the existing logo', function () {
    $owner = User::factory()->agency()->create();
    $agency = Agency::factory()->create([
        'user_id' => $owner->id,
        'logo' => 'storage/uploads/agencies/logo.png',
    ]);

    $this->actingAs($owner)->put(route('dashboard.agency.update'), [
        'name' => $agency->name,
        'logo' => null,
    ])->assertRedirect();

    expect($agency->fresh()->logo)->toBe('storage/uploads/agencies/logo.png');
});

test('a canceled subscription keeps access until its end date', function () {
    $user = User::factory()->owner()->create();
    $plan = Plan::factory()->create(['slug' => 'pro', 'max_properties' => 10]);
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => SubscriptionStatus::Active,
        'starts_at' => now()->subDays(5),
        'ends_at' => now()->addDays(25),
    ]);

    $this->actingAs($user)->post(route('dashboard.subscription.cancel'))->assertRedirect();

    expect($subscription->fresh()->status)->toBe(SubscriptionStatus::Canceled)
        ->and($user->fresh()->activeSubscription()?->id)->toBe($subscription->id)
        ->and($user->fresh()->currentPlan()?->id)->toBe($plan->id);
});

test('visitors cannot inquire about or favorite a draft property', function () {
    $draft = Property::factory()->create(['status' => PropertyStatus::Draft]);

    $this->post(route('properties.inquiries.store', $draft), [
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'message' => 'I am interested in this property.',
    ])->assertNotFound();
    $this->assertDatabaseCount('inquiries', 0);

    $buyer = User::factory()->create();
    $this->actingAs($buyer)
        ->post(route('dashboard.favorites.toggle', $draft))
        ->assertNotFound();
    $this->actingAs($buyer)
        ->post(route('dashboard.conversations.start', $draft), ['body' => 'Hello'])
        ->assertNotFound();
});

test('a property neighborhood must belong to the selected city', function () {
    $owner = User::factory()->owner()->create();
    $city = City::factory()->create();
    $otherNeighborhood = Neighborhood::factory()->create();

    $this->actingAs($owner)->post(route('dashboard.properties.store'), [
        'title' => 'Nice apartment',
        'description' => str_repeat('A lovely home. ', 3),
        'listing_type' => 'sale',
        'property_type' => 'apartment',
        'status' => 'available',
        'city_id' => $city->id,
        'neighborhood_id' => $otherNeighborhood->id,
        'price' => 900000,
        'surface_area' => 90,
        'address' => '1 Main Street',
    ])->assertSessionHasErrors('neighborhood_id');

    $this->assertDatabaseCount('properties', 0);
});
