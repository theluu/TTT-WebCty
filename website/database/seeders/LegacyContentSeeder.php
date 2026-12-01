<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Market;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Content migrated from the previous website (thuanthanhtech.com, Vietnamese only):
 * blog articles, old job ads (drafts), projects, vision/mission/core values, hotline and social links.
 *
 * Data was scraped once into database/seeders/data/legacy (HTML cleaned, images re-encoded),
 * so deploys never fetch anything from the old server. Safe to re-run: existing rows are kept.
 *
 *   php artisan db:seed --class=LegacyContentSeeder
 */
class LegacyContentSeeder extends Seeder
{
    private const DIR = __DIR__.'/data/legacy';

    private const MEDIA_DIR = 'media/legacy';

    /** @var array<string, Media> */
    private array $media = [];

    public function run(): void
    {
        $this->settings();
        $categories = $this->categories();
        $this->posts($categories);
        $this->jobs();
        $this->caseStudies();
        $this->aboutValues();
        $this->vietnameseBlogPage();
        $this->vietnameseOffices();
    }

    /** /vi/blog lists Vietnamese articles, so its page copy is translated and approved too. */
    private function vietnameseBlogPage(): void
    {
        $page = Page::firstWhere('key', 'blog');
        if (! $page || in_array('vi', $page->published_locales ?? [], true)) {
            return;
        }
        $vi = [
            'hero' => ['title' => 'Góc chia sẻ: công nghệ, gia công phần mềm và tin tức Thuận Thành Tech', 'lead' => 'Kiến thức kỹ thuật, kinh nghiệm hợp tác phát triển phần mềm, xu hướng công nghệ và câu chuyện từ đội ngũ Thuận Thành Tech.'],
            'blog_listing' => ['featured_label' => 'Nổi bật', 'empty_text' => 'Chưa có bài viết phù hợp.'],
            'newsletter' => ['heading' => 'Nhận bài viết mới qua email.', 'lead' => 'Mỗi email một nội dung hữu ích. Hủy đăng ký bất cứ lúc nào.', 'success' => 'Cảm ơn bạn đã đăng ký.'],
        ];
        foreach ($page->sections as $section) {
            if (isset($vi[$section->type]) && ! $section->getTranslation('data', 'vi', false)) {
                $section->setTranslation('data', 'vi', [...$section->getTranslation('data', 'en'), ...$vi[$section->type]])->save();
            }
        }
        $page->update(['published_locales' => ['en', 'vi']]);
        $page->seo?->setTranslation('title', 'vi', 'Tin tức & chia sẻ kiến thức | Thuận Thành Tech')
            ->setTranslation('description', 'vi', 'Bài viết về kỹ thuật phần mềm, gia công phần mềm, chuyển đổi số, kinh doanh và tuyển dụng từ Thuận Thành Tech.')
            ->save();
    }

    /** Vietnamese office names/addresses as written on the old site. */
    private function vietnameseOffices(): void
    {
        $vi = [
            'Hanoi' => ['Hà Nội', 'Số 9 Nguyễn Xiển, Q. Thanh Xuân, TP. Hà Nội'],
            'Ho Chi Minh City' => ['TP. Hồ Chí Minh', '54/8A Nguyễn Bỉnh Khiêm, Quận 1, TP. Hồ Chí Minh'],
            'Bac Ninh' => ['Bắc Ninh', 'Bùi Xá, Ninh Xá, Thuận Thành, Bắc Ninh'],
        ];
        foreach (\App\Models\Office::all() as $office) {
            if (! isset($vi[$office->city]) || $office->getTranslation('address', 'vi', false)) {
                continue;
            }
            $office->setTranslation('name', 'vi', $vi[$office->city][0])->setTranslation('address', 'vi', $vi[$office->city][1]);
            $office->published_locales = array_values(array_unique([...($office->published_locales ?: ['en']), 'vi']));
            $office->save();
        }
    }

    private function settings(): void
    {
        foreach ([
            ['hotline', 'contact', '0936 913 166'],
            ['facebook_url', 'contact', 'https://www.facebook.com/thuanthanhtech/'],
            ['youtube_url', 'contact', 'https://www.youtube.com/channel/UC9ugUEFRtJoW1toQUlS9zjQ'],
        ] as [$key, $group, $value]) {
            Setting::firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        }
    }

    /** @return array<string, Category> */
    private function categories(): array
    {
        $names = [
            'software-outsourcing' => ['Software Outsourcing', 'Gia công phần mềm'],
            'team-models' => ['Team Models', 'Mô hình đội ngũ'],
            'engineering' => ['Engineering', 'Kỹ thuật'],
            'industry-insights' => ['Industry Insights', 'Xu hướng công nghệ'],
            'business-marketing' => ['Business & Marketing', 'Kinh doanh & Marketing'],
            'hr-recruitment' => ['HR & Recruitment', 'Nhân sự & Tuyển dụng'],
        ];
        $out = [];
        $i = 0;
        foreach ($names as $slug => [$en, $vi]) {
            $cat = Category::firstOrCreate(['slug' => $slug], [
                'name' => ['en' => $en, 'vi' => $vi], 'sort_order' => ++$i, 'is_active' => true, 'published_locales' => ['en', 'vi'],
            ]);
            if (! $cat->getTranslation('name', 'vi', false)) {
                $cat->setTranslation('name', 'vi', $vi)->save();
            }
            $out[$slug] = $cat;
        }

        $vn = Market::firstWhere('slug', 'vietnam');
        if ($vn && ! $vn->getTranslation('name', 'vi', false)) {
            $vn->setTranslation('name', 'vi', 'Việt Nam')->save();
        }

        return $out;
    }

    /** @param array<string, Category> $categories */
    private function posts(array $categories): void
    {
        $vietnam = Market::firstWhere('slug', 'vietnam');

        foreach (json_decode(File::get(self::DIR.'/posts.json'), true) as $p) {
            if (Post::where('slug', $p['slug'])->exists()) {
                continue;
            }
            $words = str_word_count(strip_tags($p['body']));
            $post = Post::create([
                'slug' => $p['slug'],
                'title' => ['vi' => $p['title']],
                'excerpt' => ['vi' => $p['excerpt'] ?: null],
                'body' => ['vi' => $this->resolveImages($p['body'], $p['title'])],
                'category_id' => $categories[$p['category']]->id ?? null,
                'cover_id' => $p['cover'] ? $this->mediaFor($p['cover'], $p['title'])->id : null,
                'author_name' => 'Thuan Thanh Tech',
                'reading_minutes' => max(1, (int) ceil($words / 200)),
                'is_featured' => $p['featured'],
                'status' => $p['status'],
                'published_at' => $p['status'] === 'published' ? Carbon::parse($p['published_at']) : null,
                'published_locales' => ['vi'],
            ]);
            if ($vietnam) {
                $post->markets()->sync([$vietnam->id]);
            }
        }
    }

    /** Old job ads are kept as drafts: they are years old and must be re-confirmed by HR. */
    private function jobs(): void
    {
        foreach (json_decode(File::get(self::DIR.'/jobs.json'), true) as $j) {
            JobPosting::firstOrCreate(['slug' => $j['slug']], [
                'title' => ['vi' => $j['title']],
                'description' => ['vi' => $this->resolveImages($j['description'], $j['title'])],
                'location' => 'Hà Nội',
                'status' => 'draft',
                'published_locales' => ['vi'],
            ]);
        }
    }

    /** Projects listed on the old homepage ("Các dự án đã thực hiện"). */
    private function caseStudies(): void
    {
        $dotnet = ['.NET / ASP.NET', 'JavaScript, HTML5, CSS3, jQuery', 'JSON API', 'SQL Server, Oracle', 'Windows', 'Git, Visual Studio 2015'];
        $projects = [
            ['etc', 'ETC', ['Angular 7, TypeScript, Bootstrap 4', 'NodeJS', 'Spring Boot 2.1, Jasper Report 5.6', 'MariaDB 10', 'CentOS 7'], ['Angular', 'Spring Boot', 'MariaDB', 'TypeScript'], 'case-etc.jpg'],
            ['banking', 'Banking', $dotnet, ['.NET', 'ASP.NET', 'SQL Server', 'Oracle'], 'case-ebanking.jpg'],
            ['promotion', 'Promotion', $dotnet, ['.NET', 'ASP.NET', 'SQL Server', 'Oracle'], 'case-promotion.jpg'],
        ];
        foreach ($projects as $i => [$slug, $title, $stack, $tags, $image]) {
            CaseStudy::firstOrCreate(['slug' => $slug], [
                'title' => ['en' => $title, 'vi' => $title],
                'summary' => [
                    'en' => "Technology: ".implode(' · ', $stack)."\nOur role: system design, implementation and deployment.",
                    'vi' => "Công nghệ: ".implode(' · ', $stack)."\nPhạm vi: thiết kế hệ thống, phát triển và triển khai.",
                ],
                'tags' => ['en' => $tags, 'vi' => $tags],
                'image_id' => $this->mediaFor($image, $title)->id,
                'sort_order' => $i + 1,
                'status' => 'published',
                'published_at' => now(),
                'published_locales' => ['en', 'vi'],
            ]);
        }
    }

    private function aboutValues(): void
    {
        $page = Page::firstWhere('key', 'about');
        if (! $page || $page->sections()->where('type', 'values')->exists()) {
            return;
        }

        $after = $page->sections()->where('type', 'process')->value('sort_order') ?? 3;
        $page->sections()->where('sort_order', '>', $after)->increment('sort_order');

        $page->sections()->create([
            'type' => 'values',
            'sort_order' => $after + 1,
            'is_active' => true,
            'data' => [
                'en' => [
                    'theme' => 'gy',
                    'heading' => 'Vision, Mission and Core Values',
                    'lead' => 'The principles that guide how Thuan Thanh Tech works with clients, partners and its own team.',
                    'pillars' => [
                        ['title' => 'Vision', 'text' => 'To become one of the leading technology companies in Vietnam, built on the trust of our clients and partners, and a place where every team member is proud to work.'],
                        ['title' => 'Mission', 'text' => 'To deliver the technology solutions and services that best meet our clients’ expectations and help them reach their long-term business goals. We measure our success by the success of our clients and partners.'],
                    ],
                    'items' => [
                        ['title' => 'Trust (Tín)', 'text' => 'We put our word first: we prepare the capability to deliver and work to meet — and exceed — our commitments on quality and timelines.'],
                        ['title' => 'Integrity (Tâm)', 'text' => 'We respect the law and keep high professional ethics. Clients are at the centre, and their satisfaction is how we measure success.'],
                        ['title' => 'Ingenuity (Trí)', 'text' => 'Creativity drives us: we try new ideas, apply new technology and keep learning as an organisation.'],
                        ['title' => 'Speed (Tốc)', 'text' => 'Speed and effectiveness in every action — decide, deliver and adapt quickly, without cutting corners.'],
                        ['title' => 'Excellence (Tinh)', 'text' => 'We bring together talented people to build excellent products and services, in a lean team with both character and skill.'],
                    ],
                ],
                'vi' => [
                    'theme' => 'gy',
                    'heading' => 'Tầm nhìn, sứ mệnh và giá trị cốt lõi',
                    'lead' => 'Những nguyên tắc định hướng cách Thuận Thành Tech làm việc với khách hàng, đối tác và đội ngũ của mình.',
                    'pillars' => [
                        ['title' => 'Tầm nhìn', 'text' => 'Từng bước trở thành một trong những công ty công nghệ hàng đầu Việt Nam. Sự tín nhiệm của khách hàng và đối tác là nhân tố quan trọng cho thành công của chúng tôi, và mỗi nhân viên đều có thể tự hào khi làm việc tại Thuận Thành Tech.'],
                        ['title' => 'Sứ mệnh', 'text' => 'Đem lại những giải pháp và dịch vụ công nghệ tốt nhất nhằm đáp ứng kỳ vọng của khách hàng, giúp khách hàng đạt được mục tiêu trong chiến lược kinh doanh lâu dài. Chúng tôi đánh giá thành công dựa trên thành công của khách hàng và đối tác.'],
                    ],
                    'items' => [
                        ['title' => 'Tín', 'text' => 'Đặt chữ Tín lên hàng đầu: chuẩn bị đầy đủ năng lực thực thi, nỗ lực đảm bảo đúng và cao hơn các cam kết về chất lượng và tiến độ với khách hàng, đối tác.'],
                        ['title' => 'Tâm', 'text' => 'Thượng tôn pháp luật, giữ đạo đức nghề nghiệp ở tiêu chuẩn cao nhất; lấy khách hàng làm trung tâm và coi sự hài lòng của khách hàng là thước đo thành công.'],
                        ['title' => 'Trí', 'text' => 'Coi sáng tạo là sức sống; dám nghĩ dám làm, ứng dụng công nghệ mới và theo đuổi mô hình “Doanh nghiệp học tập”.'],
                        ['title' => 'Tốc', 'text' => '“Tốc độ, hiệu quả trong từng hành động”: quyết định nhanh, triển khai nhanh, thích ứng nhanh, nhưng không nhanh ẩu đoảng.'],
                        ['title' => 'Tinh', 'text' => 'Tập hợp những con người tinh hoa để làm nên sản phẩm – dịch vụ tinh hoa; xây dựng đội ngũ tinh gọn, có cả Đức và Tài.'],
                    ],
                ],
            ],
        ]);
    }

    /** Replace {{media:file}} tokens with public URLs of imported media. */
    private function resolveImages(string $html, string $alt): string
    {
        return preg_replace_callback('/\{\{media:([^}]+)\}\}/', fn ($m) => '/storage/'.$this->mediaFor($m[1], $alt)->path, $html);
    }

    private function mediaFor(string $file, string $alt): Media
    {
        $path = self::MEDIA_DIR.'/'.$file;
        if (isset($this->media[$path])) {
            return $this->media[$path];
        }
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            $disk->put($path, File::get(self::DIR.'/images/'.$file));
        }
        $bytes = $disk->get($path);
        $size = @getimagesizefromstring($bytes) ?: [null, null, 'mime' => null];

        return $this->media[$path] = Media::firstOrCreate(['path' => $path], [
            'disk' => 'public',
            'filename' => $file,
            'mime' => $size['mime'] ?? 'image/jpeg',
            'size' => strlen($bytes),
            'width' => $size[0],
            'height' => $size[1],
            'alt' => ['vi' => $alt],
        ]);
    }
}
