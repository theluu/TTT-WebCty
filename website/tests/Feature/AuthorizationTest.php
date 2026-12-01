<?php

use App\Models\ContactLead;
use App\Models\JobApplication;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed([DatabaseSeeder::class, RoleSeeder::class]);
});

function userWithRole(?string $role): User
{
    $user = User::factory()->create();
    if ($role) {
        $user->assignRole($role);
    }

    return $user;
}

it('redirects guests to the admin login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('forbids users without a role', function () {
    $this->actingAs(userWithRole(null))->get('/admin')->assertForbidden();
});

it('applies the role matrix in policies', function (string $role, array $allowed, array $denied) {
    $user = userWithRole($role);
    foreach ($allowed as $model) {
        expect($user->can('viewAny', $model))->toBeTrue("$role should access $model");
    }
    foreach ($denied as $model) {
        expect($user->can('viewAny', $model))->toBeFalse("$role should not access $model");
    }
})->with([
    'marketing' => ['marketing', [Post::class, App\Models\Page::class, App\Models\Service::class, App\Models\SeoMetadata::class, App\Models\Menu::class, App\Models\Media::class], [ContactLead::class, JobApplication::class, User::class, App\Models\Setting::class]],
    'hr' => ['hr', [App\Models\JobPosting::class, JobApplication::class], [ContactLead::class, Post::class, User::class]],
    'sales' => ['sales', [ContactLead::class], [JobApplication::class, Post::class, App\Models\JobPosting::class, User::class]],
    'super_admin' => ['super_admin', [ContactLead::class, JobApplication::class, Post::class, User::class, App\Models\Setting::class, App\Models\Language::class], []],
]);

it('enforces authorization on admin URLs, not only the menu', function () {
    $this->actingAs(userWithRole('marketing'))->get('/admin/contact-leads')->assertForbidden();
    $this->actingAs(userWithRole('sales'))->get('/admin/contact-leads')->assertOk();
    $this->actingAs(userWithRole('sales'))->get('/admin/job-applications')->assertForbidden();
    $this->actingAs(userWithRole('hr'))->get('/admin/posts')->assertForbidden();
});

it('lets only authorized roles download a CV', function () {
    Storage::fake('private');
    Storage::disk('private')->put('cv/2026/12/a.pdf', '%PDF-1.4 test');
    $app = JobApplication::create(['full_name' => 'A', 'email' => 'a@x.test', 'cv_path' => 'cv/2026/12/a.pdf', 'cv_original_name' => 'Nguyen Van A.pdf', 'cv_mime' => 'application/pdf', 'consent_at' => now()]);

    $this->get(route('admin.cv', $app))->assertRedirect('/admin/login');
    $this->actingAs(userWithRole('sales'))->get(route('admin.cv', $app))->assertForbidden();
    $this->actingAs(userWithRole('marketing'))->get(route('admin.cv', $app))->assertForbidden();
    $this->actingAs(userWithRole('hr'))->get(route('admin.cv', $app))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename="Nguyen Van A.pdf"');
});

it('renders every admin page for a super admin', function () {
    $admin = userWithRole('super_admin');
    $pages = ['/admin', '/admin/pages', '/admin/services', '/admin/products', '/admin/technologies', '/admin/industries',
        '/admin/case-studies', '/admin/team-members', '/admin/offices', '/admin/faqs', '/admin/posts', '/admin/categories',
        '/admin/markets', '/admin/subscribers', '/admin/jobs', '/admin/job-applications', '/admin/contact-leads',
        '/admin/media', '/admin/menus', '/admin/seo', '/admin/languages', '/admin/users', '/admin/roles', '/admin/settings',
        '/admin/posts/create', '/admin/services/1/edit', '/admin/pages/1/edit', '/admin/menus/1/edit'];
    foreach ($pages as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

it('sanitizes rich text when saving', function () {
    $post = Post::first();
    $post->update(['body' => ['en' => '<p onclick="x()">Hi</p><script>alert(1)</script><img src=x onerror=alert(1)>']]);
    $body = $post->fresh()->getTranslation('body', 'en');
    expect($body)->toContain('<p>Hi</p>')->not->toContain('script')->not->toContain('onerror')->not->toContain('onclick');
});
