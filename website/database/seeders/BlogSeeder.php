<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Market;
use App\Models\Post;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

/**
 * Titles come from the design's SEO editorial calendar. The design marks them
 * "[Draft articles … Validate sources and authorship before publishing]", so every
 * post is seeded as a draft without body text.
 */
class BlogSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        $categories = collect([
            ['software-outsourcing', 'Software Outsourcing'],
            ['team-models', 'Team Models'],
            ['engineering', 'Engineering'],
            ['industry-insights', 'Industry Insights'],
        ])->mapWithKeys(fn ($c, $i) => [$c[0] => Category::firstOrCreate(['slug' => $c[0]], [
            'name' => $this->en($c[1]), 'sort_order' => $i + 1, 'is_active' => true, 'published_locales' => ['en'],
        ])]);

        $markets = collect([
            ['us-uk', 'US/UK'],
            ['korea', 'Korea'],
            ['japan', 'Japan'],
            ['vietnam', 'Vietnam'],
        ])->mapWithKeys(fn ($m, $i) => [$m[0] => Market::firstOrCreate(['slug' => $m[0]], [
            'name' => $this->en($m[1]), 'sort_order' => $i + 1, 'is_active' => true, 'published_locales' => ['en'],
        ])]);

        foreach ([
            ['software-outsourcing-in-vietnam-buyers-guide', 'Software Outsourcing in Vietnam: What Buyers Should Evaluate Before Choosing a Partner', 'A buyer’s guide to the questions that matter before you choose a software outsourcing partner in Vietnam.', 'software-outsourcing', ['us-uk', 'korea', 'japan'], true],
            ['software-outsourcing-costs-in-vietnam', 'Software Outsourcing Costs in Vietnam: Key Pricing Factors', 'Pricing models, staffing factors, scope, seniority and procurement questions.', 'software-outsourcing', ['us-uk', 'korea', 'japan'], true],
            ['staff-augmentation-vs-dedicated-teams', 'Staff Augmentation vs. Dedicated Teams: Which Model Fits Your Roadmap?', 'Compare ownership, management, flexibility, risks and decision criteria.', 'team-models', ['us-uk', 'korea', 'japan'], true],
            ['how-to-evaluate-an-offshore-software-development-partner', 'How to Evaluate an Offshore Software Development Partner', 'A vendor assessment checklist covering security, delivery, communication and references.', 'software-outsourcing', ['us-uk', 'korea', 'japan'], false],
            ['vietnam-vs-india-software-outsourcing', 'Vietnam vs. India for Software Outsourcing: A Buyer’s Framework', 'A framework for comparing options using current, cited market data.', 'industry-insights', ['us-uk'], false],
            ['how-to-onboard-remote-software-engineers', 'How to Onboard Remote Software Engineers', 'Access, documentation, communication, first-sprint objectives and feedback loops.', 'engineering', ['us-uk', 'korea', 'japan'], false],
            ['offshore-development-team-communication', 'Offshore Development Team Communication: Practical Ways to Reduce Risk', 'Overlapping hours, escalation, reporting and decision logs.', 'engineering', ['us-uk', 'korea', 'japan'], false],
            ['project-based-development-vs-staff-augmentation', 'Project-Based Development vs. Staff Augmentation', 'Compare fit by scope certainty, internal management and commercial structure.', 'team-models', ['us-uk', 'korea', 'japan'], false],
            ['questions-before-hiring-software-developers-in-vietnam', 'Questions to Ask Before Hiring Software Developers in Vietnam', 'Interview, legal, delivery and security questions for buyers.', 'software-outsourcing', ['us-uk', 'korea', 'japan'], false],
            ['qa-outsourcing-what-to-define', 'QA Outsourcing: What to Define Before Engagement', 'Test scope, environments, acceptance criteria and reporting.', 'engineering', ['us-uk', 'korea', 'japan'], false],
            ['shopify-development-outsourcing', 'Shopify Development Outsourcing: Planning Integrations and Migrations', 'Requirements and migration risks to plan for.', 'industry-insights', ['us-uk', 'korea', 'japan'], false],
        ] as [$slug, $title, $excerpt, $category, $postMarkets, $featured]) {
            $post = Post::firstOrCreate(['slug' => $slug], [
                'title' => $this->en($title),
                'excerpt' => $this->en($excerpt),
                'category_id' => $categories[$category]->id,
                'is_featured' => $featured,
                ...$this->draft(),
            ]);
            if ($post->wasRecentlyCreated) {
                $post->markets()->sync(collect($postMarkets)->map(fn ($m) => $markets[$m]->id));
            }
        }
    }
}
