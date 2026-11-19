<?php

use App\Enums\PropertyStatus;
use App\Models\City;
use App\Models\Property;
use App\Models\User;
use App\Notifications\NewInquiryReceived;
use Illuminate\Support\Facades\Notification;

test('public marketplace pages render', function () {
    $property = Property::factory()->create();

    $this->get('/')->assertOk();
    $this->get('/properties')->assertOk();
    $this->get(route('properties.show', $property))->assertOk();
    $this->get('/agencies')->assertOk();
    $this->get('/pricing')->assertOk();
});

test('draft properties are hidden from the public', function () {
    $property = Property::factory()->create(['status' => PropertyStatus::Draft]);

    $this->get(route('properties.show', $property))->assertNotFound();
});

test('owners can see their own draft property page', function () {
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create(['status' => PropertyStatus::Draft]);

    $this->actingAs($owner)
        ->get(route('properties.show', $property))
        ->assertOk();
});

test('property filters narrow down results', function () {
    $city = City::factory()->create();

    Property::factory()->for($city)->create(['title' => 'Marina Apartment', 'listing_type' => 'rent']);
    Property::factory()->create(['title' => 'Atlas Villa', 'listing_type' => 'sale']);

    $this->get('/properties?listing=rent')
        ->assertOk()
        ->assertSee('Marina Apartment')
        ->assertDontSee('Atlas Villa');

    $this->get('/properties?q=Atlas')
        ->assertOk()
        ->assertSee('Atlas Villa')
        ->assertDontSee('Marina Apartment');
});

test('a visitor can send an inquiry that notifies the owner', function () {
    Notification::fake();

    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create();

    $this->post(route('properties.inquiries.store', $property), [
        'name' => 'Salma Alaoui',
        'email' => 'salma@example.ma',
        'phone' => '+212 600 000 000',
        'message' => 'I would like to schedule a viewing this week.',
    ])->assertRedirect();

    $this->assertDatabaseHas('inquiries', [
        'property_id' => $property->id,
        'email' => 'salma@example.ma',
    ]);

    Notification::assertSentTo($owner, NewInquiryReceived::class);
});

test('an inquiry requires a meaningful message', function () {
    $property = Property::factory()->create();

    $this->post(route('properties.inquiries.store', $property), [
        'name' => 'Salma Alaoui',
        'email' => 'salma@example.ma',
        'message' => 'short',
    ])->assertSessionHasErrors('message');
});

test('the listings and property pages render live map markers', function () {
    $property = Property::factory()->create(['latitude' => 31.6295, 'longitude' => -7.9811]);

    $this->get(route('properties.index'))
        ->assertOk()
        ->assertSee('data-map', false)
        ->assertSee('31.6295', false);

    $this->get(route('properties.show', $property))
        ->assertOk()
        ->assertSee('data-map', false)
        ->assertSee('31.6295', false);
});
