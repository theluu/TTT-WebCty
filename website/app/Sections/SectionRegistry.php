<?php

namespace App\Sections;

use InvalidArgumentException;

class SectionRegistry
{
    /** @var array<int, class-string<SectionType>> */
    private const TYPES = [
        Types\Hero::class,
        Types\TechMarquee::class,
        Types\EngagementModels::class,
        Types\Capabilities::class,
        Types\Industries::class,
        Types\Process::class,
        Types\ProcessIntro::class,
        Types\ValueProposition::class,
        Types\Intro::class,
        Types\CaseStudies::class,
        Types\FeaturedPosts::class,
        Types\CallToAction::class,
        Types\ServicesDetail::class,
        Types\Technologies::class,
        Types\Products::class,
        Types\FaqList::class,
        Types\CompanyGlance::class,
        Types\Team::class,
        Types\Offices::class,
        Types\JobFacts::class,
        Types\JobList::class,
        Types\ApplyForm::class,
        Types\BlogListing::class,
        Types\Newsletter::class,
        Types\ContactForm::class,
        Types\QuickContact::class,
        Types\RichText::class,
        Types\Values::class,
    ];

    /** @var array<string, SectionType>|null */
    private static ?array $instances = null;

    /** @return array<string, SectionType> */
    public static function all(): array
    {
        if (self::$instances === null) {
            self::$instances = [];
            foreach (self::TYPES as $class) {
                $type = new $class;
                self::$instances[$type->key()] = $type;
            }
        }

        return self::$instances;
    }

    public static function get(string $key): SectionType
    {
        return self::all()[$key] ?? throw new InvalidArgumentException("Unknown section type [$key].");
    }

    public static function has(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    /** @return array<string, string> key => Vietnamese label */
    public static function options(): array
    {
        return array_map(fn (SectionType $t) => $t->label(), self::all());
    }
}
