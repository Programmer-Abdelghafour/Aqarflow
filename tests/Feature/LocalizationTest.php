<?php

use App\Http\Middleware\SetLocale;

it('switches the application locale through the language route', function () {
    $this->get('/language/fr')->assertRedirect();
    expect(session('locale'))->toBe('fr');

    $this->get('/')->assertOk()->assertSee('lang="fr"', false);
});

it('renders arabic pages right to left', function () {
    session(['locale' => 'ar']);

    $this->get('/')
        ->assertOk()
        ->assertSee('lang="ar"', false)
        ->assertSee('dir="rtl"', false)
        ->assertSee('العقارات المغربية');
});

it('rejects unsupported locales', function () {
    $this->get('/language/de')->assertNotFound();
});

it('translates front-end strings and validation messages', function () {
    expect(trans('Morocco real estate', [], 'fr'))->toBe('Immobilier au Maroc')
        ->and(trans('Morocco real estate', [], 'ar'))->toBe('العقارات المغربية')
        ->and(trans('validation.required', ['attribute' => 'email'], 'fr'))->toContain('obligatoire')
        ->and(trans('validation.required', ['attribute' => 'email'], 'ar'))->toContain('مطلوب');
});

it('falls back to the default locale for invalid sessions', function () {
    session(['locale' => 'xx']);

    $this->get('/')->assertOk()->assertSee('lang="'.config('app.locale').'"', false);
    expect(in_array(session('locale'), SetLocale::SUPPORTED, true))->toBeFalse();
});
