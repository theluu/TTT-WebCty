<?php

use Database\Seeders\PageSeeder;
use App\Models\Menu;
use App\Models\Setting;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(PageSeeder::class));

it('shares locale, alternates and localized route URLs', function () {
    $this->get('/vi/about-us')->assertInertia(fn (Assert $page) => $page
        ->where('locale', 'vi')
        ->where('alternates.en', url('/en/about-us'))
        ->where('alternates.ja', url('/ja/about-us'))
        ->where('routes.contact', url('/vi/contact'))
        ->where('routes', fn ($r) => $r['forms.contact'] === url('/vi/forms/contact'))
        ->has('locales', 4)
        ->has('translations')
        ->etc());
});

it('keeps the slug in alternates of a detail route', function () {
    $this->get('/ja/services')->assertInertia(fn (Assert $page) => $page
        ->where('alternates.ko', url('/ko/services'))
        ->etc());
});

it('shares the header menu with active state', function () {
    $menu = Menu::create(['key' => 'header', 'name' => 'Header']);
    $menu->items()->create(['label' => ['en' => 'Careers', 'vi' => 'Tuyển dụng'], 'route_name' => 'careers.index', 'sort_order' => 1]);
    $menu->items()->create(['label' => ['en' => 'Hidden'], 'route_name' => 'blog.index', 'sort_order' => 2, 'is_active' => false]);

    $this->get('/vi/careers')->assertInertia(fn (Assert $page) => $page
        ->has('menus.header', 1)
        ->where('menus.header.0.label', 'Tuyển dụng')
        ->where('menus.header.0.href', url('/vi/careers'))
        ->where('menus.header.0.active', true)
        ->etc());
});

it('shares only public settings', function () {
    Setting::create(['key' => 'email', 'value' => 'contact@thuanthanhtech.com']);
    Setting::create(['key' => 'notify_sales_email', 'value' => 'secret@example.com']);
    $this->get('/en/contact')->assertInertia(fn (Assert $page) => $page
        ->where('settings.email', 'contact@thuanthanhtech.com')
        ->missing('settings.notify_sales_email')
        ->etc());
});

it('loads UI translations for the locale', function () {
    $this->get('/vi/contact')->assertInertia(fn (Assert $page) => $page
        ->where('translations.Get a Proposal', 'Nhận đề xuất')
        ->etc());
});

it('serves menus from a serializing cache store (Laravel 13 blocks object unserialize)', function () {
    config(['cache.default' => 'file']);
    \Illuminate\Support\Facades\Cache::flush();
    $menu = Menu::create(['key' => 'header', 'name' => 'Header']);
    $menu->items()->create(['label' => ['en' => 'Careers'], 'route_name' => 'careers.index', 'sort_order' => 1]);

    $this->get('/en/careers')->assertOk();
    $this->get('/en/careers')->assertOk()->assertInertia(fn (Assert $page) => $page->where('menus.header.0.label', 'Careers')->etc());
    \Illuminate\Support\Facades\Cache::flush();
});
