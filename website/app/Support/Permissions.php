<?php

namespace App\Support;

/**
 * Single source of truth for the role matrix (PROJECT.md §4):
 * Super Admin: everything · Marketing: content/blog/SEO · HR: recruitment · Sales: leads.
 */
final class Permissions
{
    public const CONTENT = 'content.manage';      // pages, sections, services, products, technologies, industries, case studies, team, offices, FAQs

    public const BLOG = 'blog.manage';            // posts, categories, markets, subscribers

    public const SEO = 'seo.manage';              // SEO metadata, menus

    public const MEDIA = 'media.manage';

    public const JOBS = 'jobs.manage';

    public const APPLICATIONS = 'applications.manage'; // incl. CV download

    public const LEADS = 'leads.manage';

    public const SYSTEM = 'system.manage';        // languages, settings

    public const USERS = 'users.manage';          // users, roles

    public const ROLES = [
        'super_admin' => ['*'],
        'marketing' => [self::CONTENT, self::BLOG, self::SEO, self::MEDIA],
        'hr' => [self::JOBS, self::APPLICATIONS, self::MEDIA],
        'sales' => [self::LEADS],
    ];

    /** @return array<int, string> */
    public static function all(): array
    {
        return [self::CONTENT, self::BLOG, self::SEO, self::MEDIA, self::JOBS, self::APPLICATIONS, self::LEADS, self::SYSTEM, self::USERS];
    }

    /** Vietnamese labels for the admin. */
    public const LABELS = [
        self::CONTENT => 'Quản lý nội dung',
        self::BLOG => 'Quản lý blog',
        self::SEO => 'Quản lý SEO & menu',
        self::MEDIA => 'Quản lý media',
        self::JOBS => 'Quản lý việc làm',
        self::APPLICATIONS => 'Quản lý hồ sơ ứng viên (tải CV)',
        self::LEADS => 'Quản lý khách hàng tiềm năng',
        self::SYSTEM => 'Cấu hình hệ thống',
        self::USERS => 'Quản lý người dùng & vai trò',
    ];

    public const ROLE_LABELS = ['super_admin' => 'Super Admin', 'marketing' => 'Marketing', 'hr' => 'HR', 'sales' => 'Sales'];
}
