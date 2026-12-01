<?php

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class]);
});

it('shares offices, products and contact channels for the footer', function () {
    $this->get('/en')->assertInertia(fn (Assert $p) => $p
        ->has('footer.offices', 3)
        ->where('footer.offices.0.city', 'Hanoi')
        ->has('footer.products', 4)
        ->where('footer.products.0.url', url('/en/products/iet-edu-electronic-contact-book'))
        ->where('settings.hotline', '0936 913 166')
        ->where('settings.facebook_url', 'https://www.facebook.com/thuanthanhtech/')
        ->has('settings.youtube_url')
        ->etc());
});

it('localizes footer product links', function () {
    $this->get('/vi/contact')->assertInertia(fn (Assert $p) => $p
        ->where('footer.products.0.url', url('/vi/products/iet-edu-electronic-contact-book'))->etc());
});
