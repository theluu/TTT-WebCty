<?php

use App\Filament\Pages\Settings;
use App\Filament\Resources\ContactLeads\Pages\EditContactLead;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\RelationManagers\SectionsRelationManager;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Services\Pages\EditService;
use App\Models\ContactLead;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('super_admin');
    $this->actingAs($this->admin);
    Filament::setCurrentPanel('admin');
});

it('saves a Vietnamese translation without touching English', function () {
    $service = Service::firstWhere('slug', 'staff-augmentation');
    Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
        ->set('activeLocale', 'vi')
        ->fillForm(['title' => 'Tăng cường nhân sự IT'])
        ->call('save')
        ->assertHasNoFormErrors();

    $service->refresh();
    expect($service->getTranslation('title', 'vi'))->toBe('Tăng cường nhân sự IT')
        ->and($service->getTranslation('title', 'en'))->toBe('IT Staff Augmentation');
});

it('creates a draft post and publishes it with a default date', function () {
    Livewire::test(CreatePost::class)
        ->fillForm(['title' => 'New guide', 'slug' => 'new-guide', 'excerpt' => 'Ex', 'status' => 'published', 'published_locales' => ['en']])
        ->call('create')
        ->assertHasNoFormErrors();

    $post = Post::firstWhere('slug', 'new-guide');
    expect($post->isVisible())->toBeTrue()->and($post->published_at)->not->toBeNull();
});

it('rejects an invalid slug', function () {
    Livewire::test(CreatePost::class)
        ->fillForm(['title' => 'X', 'slug' => 'Bad Slug!', 'status' => 'draft'])
        ->call('create')
        ->assertHasFormErrors(['slug']);
});

it('edits a section through its typed form', function () {
    $page = Page::firstWhere('key', 'home');
    $hero = $page->sections()->where('type', 'hero')->first();

    Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $page, 'pageClass' => EditPage::class])
        ->callAction(TestAction::make(EditAction::class)->table($hero), [
            'data' => ['title' => 'Updated hero title', 'lead' => 'New lead'],
        ])
        ->assertHasNoFormErrors();

    expect($hero->fresh()->getTranslation('data', 'en')['title'])->toBe('Updated hero title');
});

it('requires the hero title', function () {
    $page = Page::firstWhere('key', 'home');
    $hero = $page->sections()->where('type', 'hero')->first();

    Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $page, 'pageClass' => EditPage::class])
        ->callAction(TestAction::make(EditAction::class)->table($hero), ['data' => ['title' => '']])
        ->assertHasFormErrors(['data.title']);
});

it('updates a lead status', function () {
    $lead = ContactLead::create(['full_name' => 'L', 'email' => 'l@x.test', 'consent_at' => now()]);
    Livewire::test(EditContactLead::class, ['record' => $lead->getRouteKey()])
        ->fillForm(['status' => 'qualified', 'notes' => 'Call Monday'])
        ->call('save')
        ->assertHasNoFormErrors();
    expect($lead->fresh()->status->value)->toBe('qualified');
});

it('saves settings', function () {
    Livewire::test(Settings::class)
        ->fillForm(['business_hours' => 'Mon–Fri 8:30–17:30 (GMT+7)', 'notify_sales_email' => 'sales@thuanthanhtech.com'])
        ->call('save')
        ->assertHasNoFormErrors();
    expect(Setting::get('business_hours'))->toBe('Mon–Fri 8:30–17:30 (GMT+7)');
});

it('hides settings from marketing', function () {
    $m = User::factory()->create();
    $m->assignRole('marketing');
    $this->actingAs($m)->get('/admin/settings')->assertForbidden();
});
