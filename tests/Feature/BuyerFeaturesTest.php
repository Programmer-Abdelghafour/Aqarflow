<?php

use App\Models\Conversation;
use App\Models\Property;
use App\Models\User;

test('a user can toggle a property in their favorites', function () {
    $user = User::factory()->create();
    $property = Property::factory()->create();

    $this->actingAs($user)
        ->post(route('dashboard.favorites.toggle', $property))
        ->assertRedirect();

    expect($user->favorites()->whereKey($property->id)->exists())->toBeTrue();

    $this->actingAs($user)
        ->post(route('dashboard.favorites.toggle', $property))
        ->assertRedirect();

    expect($user->favorites()->whereKey($property->id)->exists())->toBeFalse();
});

test('the favorites page lists saved properties', function () {
    $user = User::factory()->create();
    $property = Property::factory()->create();
    $user->favorites()->attach($property->id);

    $this->actingAs($user)
        ->get(route('dashboard.favorites.index'))
        ->assertOk()
        ->assertSee($property->title);
});

test('buyers land on the buyer dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Saved', false);
});

test('a buyer can start a conversation about a property', function () {
    $buyer = User::factory()->create();
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create();

    $this->actingAs($buyer)->post(route('dashboard.conversations.start', $property), [
        'body' => 'Hello, is this property still available?',
    ])->assertRedirect();

    $this->assertDatabaseHas('conversations', [
        'property_id' => $property->id,
        'buyer_id' => $buyer->id,
        'owner_id' => $owner->id,
    ]);
});

test('a conversation can only be read by its participants', function () {
    $buyer = User::factory()->create();
    $owner = User::factory()->owner()->create();
    $stranger = User::factory()->create();
    $property = Property::factory()->for($owner)->create();

    $conversation = Conversation::factory()->create([
        'property_id' => $property->id,
        'buyer_id' => $buyer->id,
        'owner_id' => $owner->id,
    ]);

    $this->actingAs($buyer)->get(route('dashboard.conversations.show', $conversation))->assertOk();
    $this->actingAs($owner)->get(route('dashboard.conversations.show', $conversation))->assertOk();
    $this->actingAs($stranger)->get(route('dashboard.conversations.show', $conversation))->assertForbidden();
});
