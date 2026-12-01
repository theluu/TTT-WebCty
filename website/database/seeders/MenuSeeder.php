<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Services\MenuService;
use Illuminate\Database\Seeder;

/** Navigation labels include VI/JA/KO drafts for review by the company. */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'header' => ['Header', [
                [
                    [
                        'en' => 'Home',
                        'vi' => 'Trang chủ',
                        'ja' => 'ホーム',
                        'ko' => '홈',
                    ],
                    'home',
                ],
                [
                    [
                        'en' => 'Products & Services',
                        'vi' => 'Sản phẩm & Dịch vụ',
                        'ja' => '製品・サービス',
                        'ko' => '제품 및 서비스',
                    ],
                    'services.index',
                ],
                [
                    [
                        'en' => 'About Us',
                        'vi' => 'Về chúng tôi',
                        'ja' => '会社概要',
                        'ko' => '회사 소개',
                    ],
                    'about',
                ],
                [
                    [
                        'en' => 'Careers',
                        'vi' => 'Tuyển dụng',
                        'ja' => '採用情報',
                        'ko' => '채용',
                    ],
                    'careers.index',
                ],
                [
                    [
                        'en' => 'News / Blog',
                        'vi' => 'Tin tức / Blog',
                        'ja' => 'ニュース・ブログ',
                        'ko' => '뉴스 / 블로그',
                    ],
                    'blog.index',
                ],
            ]],
            'footer_services' => ['Services', [
                [
                    [
                        'en' => 'Staff Augmentation',
                    ],
                    'services.index#staff-augmentation',
                ],
                [
                    [
                        'en' => 'Dedicated Development Teams',
                    ],
                    'services.index#dedicated-development-teams',
                ],
                [
                    [
                        'en' => 'Project-Based Development',
                    ],
                    'services.index#project-based-development',
                ],
            ]],
            'footer_company' => ['Company', [
                [
                    [
                        'en' => 'About Us',
                        'vi' => 'Về chúng tôi',
                        'ja' => '会社概要',
                        'ko' => '회사 소개',
                    ],
                    'about',
                ],
                [
                    [
                        'en' => 'Careers',
                        'vi' => 'Tuyển dụng',
                        'ja' => '採用情報',
                        'ko' => '채용',
                    ],
                    'careers.index',
                ],
                [
                    [
                        'en' => 'News / Blog',
                        'vi' => 'Tin tức / Blog',
                        'ja' => 'ニュース・ブログ',
                        'ko' => '뉴스 / 블로그',
                    ],
                    'blog.index',
                ],
                [
                    [
                        'en' => 'Contact',
                        'vi' => 'Liên hệ',
                        'ja' => 'お問い合わせ',
                        'ko' => '문의',
                    ],
                    'contact',
                ],
            ]],
        ];

        foreach ($menus as $key => [$name, $items]) {
            $menu = Menu::firstOrCreate(['key' => $key], ['name' => $name]);
            if ($menu->items()->exists()) {
                continue;
            }
            foreach ($items as $i => [$label, $route]) {
                $menu->items()->create(['label' => $label, 'route_name' => $route, 'sort_order' => $i + 1]);
            }
        }

        MenuService::flush();
    }
}
