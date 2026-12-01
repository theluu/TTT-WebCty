<?php

use App\Filament\Resources\Media\Pages\CreateMedia;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('shows English, not an unapproved draft translation, on a detail page', function () {
    $post = Post::firstWhere('slug', 'qa-outsourcing-what-to-define');
    $post->update(['status' => 'published', 'published_at' => now()->subDay(), 'published_locales' => ['en'],
        'title' => ['en' => 'QA Outsourcing: What to Define Before Engagement', 'ja' => '下書きタイトル']]);

    $this->get('/ja/blog/qa-outsourcing-what-to-define')->assertInertia(fn (Assert $p) => $p
        ->where('post.title', 'QA Outsourcing: What to Define Before Engagement')->etc());

    $post->update(['published_locales' => ['en', 'ja']]);
    $this->get('/ja/blog/qa-outsourcing-what-to-define')->assertInertia(fn (Assert $p) => $p
        ->where('post.title', '下書きタイトル')->etc());
});

it('shows English items in lists when their translation is not approved', function () {
    Service::firstWhere('slug', 'staff-augmentation')->update(['short_title' => ['en' => 'Staff Augmentation', 'ja' => '下書き']]);
    $this->get('/ja')->assertInertia(fn (Assert $p) => $p
        ->where('sections', fn ($s) => collect($s)->firstWhere('type', 'engagement_models')['props']['services'][0]['short_title'] === 'Staff Augmentation')
        ->etc());
});

it('shows English page sections until the page translation is approved', function () {
    $page = Page::firstWhere('key', 'home');
    $hero = $page->sections()->where('type', 'hero')->first();
    $hero->setTranslation('data', 'vi', [...$hero->getTranslation('data', 'en'), 'title' => 'Bản nháp tiêu đề'])->save();

    $this->get('/vi')->assertInertia(fn (Assert $p) => $p->where('sections.0.props.title', 'Software Outsourcing in Vietnam, Built Around Your Team')->etc());

    $page->update(['published_locales' => ['en', 'vi']]);
    $this->get('/vi')->assertInertia(fn (Assert $p) => $p->where('sections.0.props.title', 'Bản nháp tiêu đề')->etc());
});

it('rejects SVG uploads in the media library', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->assignRole('marketing');
    $this->actingAs($admin);
    Filament::setCurrentPanel('admin');

    Livewire::test(CreateMedia::class)
        ->fillForm(['path' => UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')])
        ->call('create')
        ->assertHasFormErrors(['path']);
});

it('serves updated UI translations after the language file changes', function () {
    $path = lang_path('ko.json');
    $original = file_get_contents($path);
    try {
        $this->get('/ko/contact')->assertInertia(fn (Assert $p) => $p->where('translations.Subscribe', '구독하기')->etc());
        $json = json_decode($original, true);
        $json['Subscribe'] = '구독';
        file_put_contents($path, json_encode($json, JSON_UNESCAPED_UNICODE));
        touch($path, time() + 5);
        clearstatcache();
        $this->get('/ko/contact')->assertInertia(fn (Assert $p) => $p->where('translations.Subscribe', '구독')->etc());
    } finally {
        file_put_contents($path, $original);
    }
});
