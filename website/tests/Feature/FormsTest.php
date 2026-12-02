<?php

use App\Mail\NewContactLead;
use App\Mail\NewJobApplication;
use App\Models\ContactLead;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Setting;
use App\Models\Subscriber;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    Setting::where('key', 'notify_sales_email')->update(['value' => json_encode('sales@example.test')]);
    Setting::where('key', 'notify_hr_email')->update(['value' => json_encode('hr@example.test')]);
    Mail::fake();
    Storage::fake('private');
});

function contactPayload(array $overrides = []): array
{
    return array_merge([
        'full_name' => 'Jane Doe',
        'email' => 'jane@acme.test',
        'service_interest' => 'dedicated-development-teams',
        'technologies' => ['java', 'qa-testing'],
        'message' => 'We need two Java engineers.',
        'company' => 'Acme',
        'country' => 'Japan',
        'team_size' => '3-5',
        'timeline' => 'asap',
        'consent' => true,
        'website' => '',
        'elapsed_ms' => 8000,
        'source_page' => 'https://example.test/en/contact?utm_source=google',
        'utm' => ['utm_source' => 'google'],
    ], $overrides);
}

it('stores a contact lead and queues the sales notification', function () {
    $this->from('/en/contact')->post('/en/forms/contact', contactPayload())
        ->assertRedirect('/en/contact')->assertSessionHasNoErrors();

    $lead = ContactLead::sole();
    expect($lead->full_name)->toBe('Jane Doe')
        ->and($lead->status->value)->toBe('new')
        ->and($lead->technologies)->toBe(['java', 'qa-testing'])
        ->and($lead->utm)->toBe(['utm_source' => 'google'])
        ->and($lead->locale)->toBe('en')
        ->and($lead->consent_at)->not->toBeNull();

    Mail::assertQueued(NewContactLead::class, fn ($m) => $m->hasTo('sales@example.test') && $m->lead->is($lead));
});

it('requires name, valid email and consent', function () {
    $this->post('/en/forms/contact', contactPayload(['full_name' => '', 'email' => 'nope', 'consent' => false]))
        ->assertSessionHasErrors(['full_name', 'email', 'consent']);
    expect(ContactLead::count())->toBe(0);
    Mail::assertNothingQueued();
});

it('rejects unknown service and technology values', function () {
    $this->post('/en/forms/contact', contactPayload(['service_interest' => 'hacking', 'technologies' => ['cobol']]))
        ->assertSessionHasErrors(['service_interest', 'technologies.0']);
});

it('silently drops honeypot submissions', function () {
    $this->from('/en/contact')->post('/en/forms/contact', contactPayload(['website' => 'http://spam.test']))
        ->assertRedirect('/en/contact')->assertSessionHasNoErrors();
    expect(ContactLead::count())->toBe(0);
    Mail::assertNothingQueued();
});

it('silently drops submissions sent faster than a human can type', function () {
    $this->post('/en/forms/contact', contactPayload(['elapsed_ms' => 300]))->assertSessionHasNoErrors();
    expect(ContactLead::count())->toBe(0);
});

it('rate limits form posts to 5 per minute per IP', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/en/forms/contact', contactPayload(['email' => "u$i@acme.test"]))->assertRedirect();
    }
    $this->post('/en/forms/contact', contactPayload())->assertStatus(429);
});

it('returns a form error instead of a 429 page for Inertia requests', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/en/forms/subscribe', ['email' => "s$i@acme.test", 'elapsed_ms' => 5000]);
    }
    $this->from('/en/news')->withHeader('X-Inertia', 'true')->post('/en/forms/subscribe', ['email' => 'x@acme.test', 'elapsed_ms' => 5000])
        ->assertRedirect('/en/news')->assertSessionHasErrors('form');
});

it('stores a job application with the CV on the private disk', function () {
    $job = JobPosting::create(['slug' => 'java-dev', 'title' => ['en' => 'Java Developer'], 'status' => 'published', 'published_at' => now()->subDay()]);

    $this->post('/en/forms/apply', [
        'full_name' => 'Minh Nguyen',
        'email' => 'minh@example.test',
        'job_id' => $job->id,
        'cv' => UploadedFile::fake()->create('cv.pdf', 300, 'application/pdf'),
        'portfolio_url' => 'https://github.com/minh',
        'consent' => true,
        'elapsed_ms' => 9000,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $app = JobApplication::sole();
    expect($app->job_id)->toBe($job->id)
        ->and($app->cv_original_name)->toBe('cv.pdf')
        ->and($app->cv_path)->toStartWith('cv/');
    Storage::disk('private')->assertExists($app->cv_path);
    expect(Storage::disk('public')->exists($app->cv_path))->toBeFalse();
    Mail::assertQueued(NewJobApplication::class, fn ($m) => $m->hasTo('hr@example.test'));
});

it('accepts a general application without a CV', function () {
    $this->post('/en/forms/apply', ['full_name' => 'A', 'email' => 'a@example.test', 'job_id' => '', 'consent' => true, 'elapsed_ms' => 9000])
        ->assertSessionHasNoErrors();
    expect(JobApplication::sole()->job_id)->toBeNull();
});

it('rejects disallowed or oversized CV files', function (UploadedFile $file) {
    $this->post('/en/forms/apply', ['full_name' => 'A', 'email' => 'a@example.test', 'cv' => $file, 'consent' => true, 'elapsed_ms' => 9000])
        ->assertSessionHasErrors('cv');
    expect(JobApplication::count())->toBe(0);
})->with([
    'exe' => fn () => UploadedFile::fake()->create('cv.exe', 10, 'application/x-msdownload'),
    'php disguised' => fn () => UploadedFile::fake()->create('cv.php', 10, 'text/x-php'),
    'too big' => fn () => UploadedFile::fake()->create('cv.pdf', 6000, 'application/pdf'),
]);

it('rejects applications to unpublished jobs', function () {
    $draft = JobPosting::create(['slug' => 'secret', 'title' => ['en' => 'Secret'], 'status' => 'draft']);
    $this->post('/en/forms/apply', ['full_name' => 'A', 'email' => 'a@example.test', 'job_id' => $draft->id, 'consent' => true, 'elapsed_ms' => 9000])
        ->assertSessionHasErrors('job_id');
});

it('subscribes to the newsletter once per email', function () {
    $this->post('/vi/forms/subscribe', ['email' => 'Reader@Example.test', 'elapsed_ms' => 4000])->assertSessionHasNoErrors();
    $this->post('/vi/forms/subscribe', ['email' => 'reader@example.test', 'elapsed_ms' => 4000])->assertSessionHasNoErrors();
    expect(Subscriber::count())->toBe(1)
        ->and(Subscriber::first()->email)->toBe('reader@example.test')
        ->and(Subscriber::first()->locale)->toBe('vi')
        ->and(Subscriber::first()->consent_at)->not->toBeNull();
});

it('re-activates an unsubscribed email', function () {
    Subscriber::create(['email' => 'back@example.test', 'unsubscribed_at' => now()->subWeek()]);
    $this->post('/en/forms/subscribe', ['email' => 'back@example.test', 'elapsed_ms' => 4000]);
    expect(Subscriber::first()->unsubscribed_at)->toBeNull();
});

it('rejects an invalid newsletter email', function () {
    $this->post('/en/forms/subscribe', ['email' => 'not-an-email', 'elapsed_ms' => 4000])->assertSessionHasErrors('email');
});

it('queues notifications with retries', function () {
    $mail = new NewContactLead(ContactLead::make(['full_name' => 'x', 'email' => 'x@x.test']));
    expect($mail->tries)->toBe(5)->and($mail->backoff)->toBe([60, 300, 900]);
});
