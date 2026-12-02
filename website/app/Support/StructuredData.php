<?php

namespace App\Support;

use App\Models\Office;
use App\Models\Setting;

/** schema.org JSON-LD built only from verified data (settings + published content). */
class StructuredData
{
    public static function organization(): array
    {
        $s = Setting::allCached();

        return array_filter([
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => 'Thuan Thanh Tech',
            'legalName' => $s['legal_name'] ?? null,
            'url' => url('/'),
            'logo' => url('/images/logo-3t.png'),
            'email' => $s['email'] ?? null,
            'telephone' => $s['phone'] ?? null,
            'foundingDate' => '2016', // confirmed by the client (SEO content sheet v3)
            'address' => ! empty($s['address'])
                ? ['@type' => 'PostalAddress', 'streetAddress' => $s['address'], 'addressCountry' => 'VN']
                : (Office::visible()->ordered()->get()->map(fn ($o) => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $o->getTranslation('address', 'en', false) ?: null,
                    'addressLocality' => $o->getTranslation('name', 'en', false) ?: $o->city,
                    'addressCountry' => 'VN',
                ]))->all() ?: null),
            'contactPoint' => ! empty($s['email']) || ! empty($s['phone']) ? array_filter([
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => $s['email'] ?? null,
                'telephone' => $s['phone'] ?? null,
                'availableLanguage' => ['English', 'Japanese', 'Korean', 'Vietnamese'],
            ]) : null,
            'sameAs' => array_values(array_filter([$s['linkedin_url'] ?? null])),
        ]);
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'url' => url('/'),
            'name' => 'Thuan Thanh Tech',
            'inLanguage' => array_values(Locales::enabled()),
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    }

    /** @param array<int, array{question: string, answer: string}> $items */
    public static function faq(array $items): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
            ], $items),
        ];
    }

    /** @param array<int, array{0: string, 1: string}> $crumbs [name, url] */
    public static function breadcrumbs(array $crumbs): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs)),
        ];
    }

    /** @param array<int, array<string, mixed>> $nodes */
    public static function graph(array $nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))];
    }
}
