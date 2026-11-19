<?php

use App\Enums\PropertyStatus;
use App\Enums\UserRole;
use App\Models\City;
use App\Models\Property;
use App\Models\User;

test('an owner can publish a property', function () {
    $owner = User::factory()->owner()->create();
    $city = City::factory()->create();

    $this->actingAs($owner)->post('/dashboard/properties', [
        'title' => 'Sunny Apartment in Gauthier',
        'description' => 'A bright three-bedroom apartment in the heart of Gauthier, close to all amenities.',
        'listing_type' => 'sale',
        'property_type' => 'apartment',
        'status' => 'available',
        'city_id' => $city->id,
        'price' => 1850000,
        'surface_area' => 112,
        'rooms' => 4,
        'bedrooms' => 3,
        'bathrooms' => 2,
        'address' => '12 Rue Al Amal, Gauthier',
    ])->assertRedirect(route('dashboard.properties.index'));

    $this->assertDatabaseHas('properties', [
        'title' => 'Sunny Apartment in Gauthier',
        'user_id' => $owner->id,
        'currency' => 'MAD',
    ]);
});

test('property creation validates required fields', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)->post('/dashboard/properties', [])
        ->assertSessionHasErrors(['title', 'description', 'city_id', 'price', 'surface_area']);
});

test('an owner cannot edit another owner property', function () {
    $owner = User::factory()->owner()->create();
    $other = User::factory()->owner()->create();
    $property = Property::factory()->for($other)->create();

    $this->actingAs($owner)->get(route('dashboard.properties.edit', $property))->assertForbidden();
    $this->actingAs($owner)->patch(route('dashboard.properties.update', $property), [])->assertForbidden();
    $this->actingAs($owner)->delete(route('dashboard.properties.destroy', $property))->assertForbidden();
});

test('an owner can update their property listing', function () {
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create(['title' => 'Old title']);

    $this->actingAs($owner)->patch(route('dashboard.properties.update', $property), [
        'title' => 'New title',
        'description' => $property->description,
        'listing_type' => $property->listing_type->value,
        'property_type' => $property->property_type->value,
        'status' => PropertyStatus::Rented->value,
        'city_id' => $property->city_id,
        'price' => $property->price,
        'surface_area' => $property->surface_area,
        'address' => $property->address,
    ])->assertRedirect();

    expect($property->fresh()->title)->toBe('New title');
    expect($property->fresh()->status)->toBe(PropertyStatus::Rented);
});

test('a non-admin cannot feature their property through the edit form', function () {
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create(['is_featured' => false]);

    $this->actingAs($owner)->patch(route('dashboard.properties.update', $property), [
        'title' => $property->title,
        'description' => $property->description,
        'listing_type' => $property->listing_type->value,
        'property_type' => $property->property_type->value,
        'status' => $property->status->value,
        'city_id' => $property->city_id,
        'price' => $property->price,
        'surface_area' => $property->surface_area,
        'address' => $property->address,
        'is_featured' => true,
    ])->assertRedirect();

    expect($property->fresh()->is_featured)->toBeFalse();
});

test('an owner can delete their property', function () {
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->delete(route('dashboard.properties.destroy', $property))
        ->assertRedirect(route('dashboard.properties.index'));

    $this->assertDatabaseMissing('properties', ['id' => $property->id]);
});

test('an administrator can change listing status from the admin panel', function () {
    $admin = User::factory()->admin()->create();
    $property = Property::factory()->create(['status' => PropertyStatus::Available]);

    $this->actingAs($admin)->patch(route('admin.properties.update', $property), [
        'status' => PropertyStatus::Sold->value,
    ])->assertRedirect();

    expect($property->fresh()->status)->toBe(PropertyStatus::Sold);
});

test('an administrator cannot remove their own admin role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.users.update', $admin), [
        'role' => UserRole::User->value,
    ])->assertSessionHas('error');

    expect($admin->fresh()->role)->toBe(UserRole::Admin);
});
