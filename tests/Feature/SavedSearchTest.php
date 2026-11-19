<?php

use App\Enums\PropertyStatus;
use App\Jobs\NotifySavedSearchMatches;
use App\Models\City;
use App\Models\Property;
use App\Models\User;
use App\Notifications\NewPropertyMatch;
use Illuminate\Support\Facades\Notification;

test('a user can save a filtered search with an automatic name', function () {
    $user = User::factory()->create();
    City::factory()->create(['name' => 'Marrakech', 'slug' => 'marrakech']);

    $this->actingAs($user)->post(route('dashboard.searches.store'), [
        'name' => '',
        'filters' => ['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale'],
    ])->assertRedirect();

    $search = $user->savedSearches()->first();

    expect($search)->not->toBeNull()
        ->and($search->filters)->toMatchArray(['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale'])
        ->and($search->name)->toContain('Marrakech');
});

test('saving a search without any filter is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.searches.store'), [
        'filters' => ['q' => '', 'city' => ''],
    ])->assertSessionHas('error');

    expect($user->savedSearches()->count())->toBe(0);
});

test('the saved searches page lists the users searches with match counts', function () {
    $user = User::factory()->create();
    $city = City::factory()->create(['name' => 'Marrakech', 'slug' => 'marrakech']);

    Property::factory()->sale()->create([
        'city_id' => $city->id,
        'property_type' => 'villa',
    ]);

    $user->savedSearches()->create([
        'name' => 'Villas in Marrakech',
        'filters' => ['city' => 'marrakech', 'type' => 'villa'],
    ]);

    $this->actingAs($user)
        ->get(route('dashboard.searches.index'))
        ->assertOk()
        ->assertSee('Villas in Marrakech')
        ->assertSee('1');
});

test('a user cannot delete another users saved search', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();

    $search = $owner->savedSearches()->create([
        'name' => 'Villas',
        'filters' => ['type' => 'villa'],
    ]);

    $this->actingAs($stranger)
        ->delete(route('dashboard.searches.destroy', $search))
        ->assertForbidden();

    $this->actingAs($owner)
        ->delete(route('dashboard.searches.destroy', $search))
        ->assertRedirect();

    expect($owner->savedSearches()->count())->toBe(0);
});

test('a new matching property notifies saved search owners but not the publisher', function () {
    Notification::fake();

    $buyer = User::factory()->create();
    $owner = User::factory()->owner()->create();
    $city = City::factory()->create(['name' => 'Marrakech', 'slug' => 'marrakech']);

    $buyerSearch = $buyer->savedSearches()->create([
        'name' => 'Villas in Marrakech',
        'filters' => ['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale'],
    ]);

    $owner->savedSearches()->create([
        'name' => 'Owner alerts',
        'filters' => ['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale'],
    ]);

    $property = Property::factory()->sale()->create([
        'user_id' => $owner->id,
        'city_id' => $city->id,
        'property_type' => 'villa',
    ]);

    (new NotifySavedSearchMatches($property->id))->handle();

    Notification::assertSentTo($buyer, NewPropertyMatch::class);
    Notification::assertNotSentTo($owner, NewPropertyMatch::class);

    expect($buyerSearch->fresh()->last_notified_at)->not->toBeNull();
});

test('properties that do not match or are not published do not alert', function () {
    Notification::fake();

    $buyer = User::factory()->create();
    $city = City::factory()->create(['name' => 'Marrakech', 'slug' => 'marrakech']);

    $buyer->savedSearches()->create([
        'name' => 'Villas in Marrakech',
        'filters' => ['city' => 'marrakech', 'type' => 'villa', 'listing' => 'sale'],
    ]);

    $house = Property::factory()->sale()->create([
        'city_id' => $city->id,
        'property_type' => 'house',
    ]);

    $draft = Property::factory()->sale()->draft()->create([
        'city_id' => $city->id,
        'property_type' => 'villa',
    ]);

    expect($draft->status)->toBe(PropertyStatus::Draft);

    (new NotifySavedSearchMatches($house->id))->handle();
    (new NotifySavedSearchMatches($draft->id))->handle();

    Notification::assertNothingSent();
});
