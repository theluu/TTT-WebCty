<?php

use App\Models\CaseStudy;
use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegacyContentSeeder;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    $this->seed([DatabaseSeeder::class, LegacyContentSeeder::class]);
});

it('imports the old site articles as Vietnamese posts', function () {
    expect(Post::where('published_locales', 'like', '%vi%')->count())->toBe(36)
        ->and(Post::visible()->count())->toBe(31);

    $post = Post::firstWhere('slug', 'gia-cong-phan-mem-tai-viet-nam');
    expect($post->getTranslation('title', 'vi'))->toBe('Gia Công Phần Mềm Tại Việt Nam')
        ->and($post->getTranslation('title', 'en', false))->toBe('')
        ->and($post->published_locales)->toBe(['vi'])
        ->and($post->cover)->not->toBeNull();
    Storage::disk('public')->assertExists($post->cover->path);
});

it('leaves no links to the old (compromised) host and no unresolved image tokens', function () {
    foreach (Post::all() as $post) {
        $body = (string) $post->getTranslation('body', 'vi', false);
        expect($body)->not->toContain('thuanthanhtech.com/upload')
            ->not->toContain('ckfinder')
            ->not->toContain('{{media:')
            ->not->toContain('<script');
    }
});

it('keeps inline article images, served from this site', function () {
    $body = Post::firstWhere('slug', 'deploy-du-an-angular-va-laravel')->getTranslation('body', 'vi');
    preg_match_all('/<img[^>]+src="([^"]+)"/', $body, $m);
    expect($m[1])->not->toBeEmpty();
    foreach ($m[1] as $src) {
        expect($src)->toStartWith('/storage/media/legacy/');
        Storage::disk('public')->assertExists(substr($src, strlen('/storage/')));
    }
});

it('keeps third-party press news as drafts', function () {
    expect(Post::firstWhere('slug', 'elon-musk-noi-khong-ban-dogecoin')->isVisible())->toBeFalse();
});

it('imports old job ads as drafts only', function () {
    expect(JobPosting::count())->toBe(13)->and(JobPosting::visible()->count())->toBe(0);
});

it('publishes the projects listed on the old site as case studies', function () {
    expect(CaseStudy::visible()->pluck('slug')->all())->toEqualCanonicalizing(['etc', 'banking', 'promotion']);
    $this->get('/en')->assertInertia(fn (Assert $p) => $p
        ->where('sections', fn ($s) => collect($s)->pluck('type')->contains('case_studies'))->etc());
});

it('adds mission, vision and core values to the About page', function () {
    $section = Page::firstWhere('key', 'about')->sections()->where('type', 'values')->first();
    expect($section)->not->toBeNull()
        ->and($section->getTranslation('data', 'vi')['items'][0]['title'])->toBe('Tín');
    $this->get('/en/about-us')->assertInertia(fn (Assert $p) => $p
        ->where('sections', fn ($s) => collect($s)->pluck('type')->contains('values'))->etc());
});

it('adds the hotline and social channels from the old site', function () {
    expect(Setting::get('hotline'))->toBe('0936 913 166')
        ->and(Setting::get('facebook_url'))->toBe('https://www.facebook.com/thuanthanhtech/')
        ->and(Setting::get('youtube_url'))->toContain('youtube.com');
});

it('gives /vi/news Vietnamese page copy and Vietnamese office addresses', function () {
    $this->get('/vi/news')->assertInertia(fn (Assert $p) => $p
        ->where('sections.0.props.title', 'Góc chia sẻ: công nghệ, gia công phần mềm và tin tức Thuận Thành Tech')
        ->where('seo.robots', 'index,follow')
        ->where('footer.offices.0.address', 'Số 9 Nguyễn Xiển, Q. Thanh Xuân, TP. Hà Nội')
        ->etc());
    $this->get('/en/news')->assertInertia(fn (Assert $p) => $p
        ->where('sections.0.props.title', 'Software Outsourcing Insights, Engineering Guides and Company News')->etc());
});

it('is idempotent', function () {
    $this->seed(LegacyContentSeeder::class);
    expect(Post::where('published_locales', 'like', '%vi%')->count())->toBe(36)->and(CaseStudy::count())->toBe(3)
        ->and(Page::firstWhere('key', 'about')->sections()->where('type', 'values')->count())->toBe(1);
});
