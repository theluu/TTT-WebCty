<?php

use Database\Seeders\PageSeeder;
use App\Models\Language;

beforeEach(fn () => $this->seed(PageSeeder::class));

it('redirects the bare root to the default locale with 301', function () {
    $this->get('/')->assertStatus(301)->assertRedirect('/en');
});

it('redirects an unprefixed page URL to the default locale', function () {
    $this->get('/services')->assertStatus(301)->assertRedirect('/en/services');
    $this->get('/about-us?x=1')->assertStatus(301)->assertRedirect('/en/about-us?x=1');
});

it('returns 404 for an unsupported locale prefix', function () {
    $this->get('/fr/services')->assertNotFound();
});

it('serves a supported locale and sets the app locale', function () {
    $this->get('/vi/services')->assertOk();
    expect(app()->getLocale())->toBe('vi');
});

it('returns 404 for a locale disabled in the admin', function () {
    Language::create(['code' => 'ko', 'name' => 'Korean', 'native_name' => '한국어', 'is_enabled' => false, 'sort_order' => 4]);
    $this->get('/ko/services')->assertNotFound();
    $this->get('/ja/services')->assertOk();
});

it('never disables the default locale', function () {
    Language::create(['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'is_enabled' => false, 'sort_order' => 1]);
    $this->get('/en')->assertOk();
});

it('names every public route with a locale parameter', function () {
    foreach (['home', 'services.index', 'about', 'careers.index', 'blog.index', 'contact', 'privacy'] as $name) {
        expect(route($name, ['locale' => 'ja']))->toStartWith(url('/ja'));
    }
});
