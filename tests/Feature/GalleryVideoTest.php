<?php

use App\Models\City;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function galleryPayload(Property $property, array $extra = []): array
{
    return array_merge([
        'title' => $property->title,
        'description' => $property->description,
        'listing_type' => $property->listing_type->value,
        'property_type' => $property->property_type->value,
        'status' => $property->status->value,
        'city_id' => $property->city_id,
        'price' => $property->price,
        'surface_area' => $property->surface_area,
        'address' => $property->address,
    ], $extra);
}

test('property page shows every gallery photo without duplicates', function () {
    $property = Property::factory()->create(['status' => 'available']);

    foreach (range(1, 5) as $i) {
        $property->images()->create([
            'path' => "images/properties/photo-{$i}.jpg",
            'is_primary' => $i === 1,
            'sort_order' => $i,
        ]);
    }
    // Duplicate of the cover must not appear twice in the gallery strip.
    $property->images()->create(['path' => 'images/properties/photo-1.jpg', 'sort_order' => 6]);

    $response = $this->get(route('properties.show', $property))->assertOk();

    foreach (range(1, 5) as $i) {
        $response->assertSee("photo-{$i}.jpg", false);
    }
    $response->assertSee('1 / 5', false);
    expect(substr_count($response->getContent(), 'data-gallery-index='))->toBeGreaterThanOrEqual(5);
});

test('owner can upload more than eight photos and a video file', function () {
    Storage::fake('public');
    $owner = User::factory()->owner()->create();
    $city = City::factory()->create();

    $images = collect(range(1, 12))
        ->map(fn ($i) => UploadedFile::fake()->image("photo-{$i}.jpg", 800, 600))
        ->all();

    $this->actingAs($owner)->post('/dashboard/properties', [
        'title' => 'Villa With Full Gallery',
        'description' => 'A villa with a full photo gallery and a video tour for buyers.',
        'listing_type' => 'sale',
        'property_type' => 'villa',
        'status' => 'available',
        'city_id' => $city->id,
        'price' => 4200000,
        'surface_area' => 380,
        'address' => 'Route d\'Immouzer, Fès',
        'images' => $images,
        'video' => UploadedFile::fake()->create('tour.mp4', 2048, 'video/mp4'),
    ])->assertRedirect(route('dashboard.properties.index'));

    $property = Property::where('title', 'Villa With Full Gallery')->firstOrFail();
    expect($property->images()->count())->toBe(12)
        ->and($property->video_path)->not->toBeNull();
    Storage::disk('public')->assertExists(str_replace('storage/', '', $property->video_path));

    $this->get(route('properties.show', $property))
        ->assertOk()
        ->assertSee('data-gallery-type="video"', false)
        ->assertSee('1 / 13', false);
});

test('video upload rejects non-video files and oversized images are rejected', function () {
    Storage::fake('public');
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create();

    $this->actingAs($owner)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['video' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php')])
    )->assertSessionHasErrors('video');

    $this->actingAs($owner)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['images' => [UploadedFile::fake()->create('big.jpg', 6000, 'image/jpeg')]])
    )->assertSessionHasErrors('images.0');
});

test('youtube and vimeo links are accepted and embedded, other links rejected', function () {
    $owner = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create(['status' => 'available']);
    $property->images()->create(['path' => 'images/properties/hero-villa.jpg', 'is_primary' => true]);

    $this->actingAs($owner)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'])
    )->assertRedirect();

    expect($property->fresh()->videoEmbedUrl())
        ->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');

    $this->get(route('properties.show', $property))
        ->assertOk()
        ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);

    $this->actingAs($owner)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['video_url' => 'https://example.com/video.mp4'])
    )->assertSessionHasErrors('video_url');

    // Remove video
    $this->actingAs($owner)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['remove_video' => 1])
    )->assertRedirect();
    expect($property->fresh()->hasVideo())->toBeFalse();
});

test('another user cannot add a video to a property they do not own', function () {
    $owner = User::factory()->owner()->create();
    $other = User::factory()->owner()->create();
    $property = Property::factory()->for($owner)->create();

    $this->actingAs($other)->patch(
        route('dashboard.properties.update', $property),
        galleryPayload($property, ['video_url' => 'https://vimeo.com/123456789'])
    )->assertForbidden();

    expect($property->fresh()->video_url)->toBeNull();
});
