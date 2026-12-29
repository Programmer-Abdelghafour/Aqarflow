<?php

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

test('unverified users are redirected from the dashboard to the verification notice', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('dashboard.index'))
        ->assertRedirect(route('verification.notice'));
});

test('the verification notice page renders for unverified users', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('verification.notice'))
        ->assertOk()
        ->assertSee($user->email)
        ->assertSee('Resend verification email');
});

test('registration sends a verification notification', function () {
    Notification::fake();

    $this->post('/register', [
        'name' => 'Salma Idrissi',
        'email' => 'salma@example.ma',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'user',
    ])->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'salma@example.ma')->firstOrFail();

    expect($user->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('unverified users can resend the verification email', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('a signed verification link marks the email as verified', function () {
    $user = User::factory()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->id,
        'hash' => sha1($user->email),
    ]);

    $this->actingAs($user)
        ->get($url)
        ->assertRedirect(route('dashboard.index'))
        ->assertSessionHas('success');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('an unsigned verification link is rejected', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)]))
        ->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('verified users skip the verification notice', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('verification.notice'))
        ->assertRedirect(route('dashboard.index'));
});

test('changing the profile email resets verification', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('dashboard.profile.update'), [
            'name' => $user->name,
            'email' => 'new-address@example.ma',
            'phone' => $user->phone,
        ])
        ->assertRedirect(route('verification.notice'));

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('resending the verification email is throttled', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    for ($i = 0; $i < 6; $i++) {
        $this->actingAs($user)->post(route('verification.send'))->assertRedirect();
    }

    $this->actingAs($user)->post(route('verification.send'))->assertTooManyRequests();
});

test('unverified users are sent to the verification notice after login', function () {
    $user = User::factory()->unverified()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('verification.notice'));
});

test('unverified users cannot send property inquiries', function () {
    $user = User::factory()->unverified()->create();
    $property = \App\Models\Property::factory()->create();

    $this->actingAs($user)
        ->post(route('properties.inquiries.store', $property), [
            'name' => $user->name,
            'email' => $user->email,
            'message' => 'Hello, I am interested in this property.',
        ])
        ->assertRedirect(route('verification.notice'));

    expect(\App\Models\Inquiry::count())->toBe(0);
});

test('register page shows all three account types with a visible selected state', function () {
    $this->get('/register?role=owner')
        ->assertOk()
        ->assertSee('Browse homes')
        ->assertSee('List a property')
        ->assertSee('Manage my own listings')
        ->assertSee('Run an agency')
        ->assertSee('peer-checked:bg-ink-900', false)
        ->assertSee('dark:peer-checked:bg-gold-400', false);
});

test('home and pricing CTA cards have a dark-mode background', function () {
    $this->get('/')->assertOk()->assertSee('dark:from-ink-800', false);
    $this->get('/pricing')->assertOk()->assertSee('dark:from-ink-800', false);
});
