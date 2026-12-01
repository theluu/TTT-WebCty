<?php

namespace Database\Seeders;

use App\Models\Page;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

/**
 * Pages and their fixed-schema sections, copied from Design/*.html.
 * Sections whose content is still a placeholder in the design are seeded inactive.
 * Existing pages are never touched.
 */
class PageSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        foreach ($this->pages() as $key => $def) {
            if (Page::where('key', $key)->exists()) {
                continue;
            }

            $page = Page::create([
                'key' => $key,
                'title' => $this->en($def['title']),
                ...(($def['draft'] ?? false) ? $this->draft() : $this->published()),
            ]);

            $page->seo()->create([
                'title' => $this->en($def['seo'][0]),
                'description' => $this->en($def['seo'][1]),
            ]);

            foreach ($def['sections'] as $i => $section) {
                [$type, $data] = $section;
                $page->sections()->create([
                    'type' => $type,
                    'data' => $this->en($data),
                    'sort_order' => $i + 1,
                    'is_active' => $section[2] ?? true,
                ]);
            }
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function pages(): array
    {
        return [
            'home' => [
                'title' => 'Home',
                'seo' => [
                    'Software Outsourcing in Vietnam | Thuan Thanh Tech',
                    'Explore software outsourcing in Vietnam with Thuan Thanh Tech. Discover staff augmentation, dedicated teams and project-based development options.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'eyebrow' => 'SOFTWARE DEVELOPMENT PARTNERSHIP',
                            'title' => 'Software Outsourcing in Vietnam, Built Around Your Team',
                            'lead' => 'Work with Vietnam-based software engineers through flexible engagement models designed around your product goals, technical requirements and delivery needs.',
                            'variant' => 'default',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                            'terminal' => [
                                'command' => '3t team --stack',
                                'highlight' => 'java,react',
                                'checks' => [
                                    'Matching profiles',
                                    'Onboarding ready',
                                ],
                            ],
                        ],
                    ],
                    [
                        'tech_marquee',
                        [
                            'theme' => 'dk2',
                            'items' => [
                                'Java',
                                'Spring Boot',
                                'React',
                                'JavaScript',
                                'TypeScript',
                                'Angular',
                                'Node.js',
                                'Shopify',
                                'Python',
                                '.NET',
                                'PHP',
                                'Redux',
                                'MySQL',
                                'MongoDB',
                                'RabbitMQ',
                                'Docker',
                                'Firebase',
                            ],
                        ],
                    ],
                    [
                        'engagement_models',
                        [
                            'theme' => 'wh',
                            'heading' => 'Choose the Right Software Development Engagement Model',
                        ],
                    ],
                    [
                        'capabilities',
                        [
                            'theme' => 'dk',
                            'heading' => 'Engineering Capabilities for Different Product Needs',
                            'lead' => 'Explore our capabilities across Java, front-end development, React Native, Shopify, AI, and QA and testing, and discuss your specific stack with our team.',
                            'stats' => [
                                [
                                    'value' => 3,
                                    'label' => 'Engagement models',
                                ],
                                [
                                    'value' => 6,
                                    'label' => 'Engineering capabilities',
                                ],
                                [
                                    'value' => 4,
                                    'label' => 'Industry focus areas',
                                ],
                                [
                                    'value' => 5,
                                    'label' => 'Steps to get started',
                                ],
                            ],
                            'chips' => [
                                'Java',
                                'Front-end development',
                                'React Native',
                                'Shopify',
                                'AI',
                                'QA & testing',
                            ],
                        ],
                    ],
                    [
                        'industries',
                        [
                            'theme' => 'bl',
                            'heading' => 'Technology Solutions Informed by Your Industry',
                            'lead' => 'Explore how software engineering needs vary across banking, fintech, data and e-commerce.',
                        ],
                    ],
                    [
                        'process',
                        [
                            'theme' => 'wh',
                            'heading' => 'From Your Requirements to a Working Collaboration',
                            'variant' => 's5',
                            'steps' => [
                                [
                                    'title' => 'Discovery',
                                    'text' => 'Share your business objectives, roles, technology stack, timeline and working preferences.',
                                ],
                                [
                                    'title' => 'Team matching',
                                    'text' => 'Review relevant engineering profiles and clarify skills, availability and expectations.',
                                ],
                                [
                                    'title' => 'Technical conversations',
                                    'text' => 'Meet shortlisted engineers or delivery representatives to assess fit.',
                                ],
                                [
                                    'title' => 'Onboarding',
                                    'text' => 'Align on access, communication routines, responsibilities and initial priorities.',
                                ],
                                [
                                    'title' => 'Ongoing collaboration',
                                    'text' => 'Review progress and discuss adjustments as your delivery needs evolve.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'value_prop',
                        [
                            'theme' => 'dk',
                            'heading' => 'A Software Development Partner That Works With Your Business',
                            'lead' => 'Good outsourcing starts with a clear understanding of what you are building, how your team works and what successful delivery looks like. We focus our conversations on technical fit, collaboration and project expectations.',
                            'points' => [
                                'Clear discussions on technical fit before any engagement begins',
                                'Collaboration routines agreed up front',
                                'Project expectations and responsibilities made explicit',
                            ],
                        ],
                    ],
                    [
                        'case_studies',
                        [
                            'theme' => 'dk2',
                            'heading' => 'Explore Our Work',
                            'variant' => 'full',
                            'limit' => 3,
                        ],
                    ],
                    [
                        'featured_posts',
                        [
                            'theme' => 'wh',
                            'heading' => 'Practical Insights on Software Outsourcing',
                            'limit' => 2,
                        ],
                    ],
                    [
                        'cta',
                        [
                            'theme' => 'rd',
                            'heading' => 'Planning Your Next Software Development Project?',
                            'lead' => 'Tell us about your project, the skills you need and your expected timeline. We will review your enquiry and discuss suitable next steps.',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                        ],
                    ],
                ],
            ],
            'services' => [
                'title' => 'Products & Services',
                'seo' => [
                    'Software Outsourcing Services | Thuan Thanh Tech',
                    'Explore software outsourcing services from Thuan Thanh Tech, including staff augmentation, dedicated development teams and project-based software delivery.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'eyebrow' => 'SOFTWARE OUTSOURCING SERVICES',
                            'title' => 'Software Outsourcing Services for Your Development Roadmap',
                            'lead' => 'Choose an engagement model that fits your technical requirements, internal resources and project goals. Our team can discuss the scope, collaboration structure and engineering skills relevant to your needs.',
                            'variant' => 'default',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                            'terminal' => [
                                'command' => '3t engage --model',
                                'highlight' => 'dedicated',
                                'checks' => [
                                    'Scope aligned',
                                    'Team structure agreed',
                                ],
                            ],
                        ],
                    ],
                    [
                        'services_detail',
                        [
                            'theme' => 'wh',
                            'heading' => 'Three Ways to Work With Our Engineering Team',
                        ],
                    ],
                    [
                        'technologies',
                        [
                            'theme' => 'dk',
                            'heading' => 'Technology Expertise to Match Your Requirements',
                        ],
                    ],
                    [
                        'process',
                        [
                            'theme' => 'bl',
                            'heading' => 'A Clear Approach to Starting a Project',
                            'variant' => 's5',
                            'steps' => [
                                [
                                    'title' => 'Share requirements',
                                    'text' => 'Tell us your goals, skills and timeline.',
                                ],
                                [
                                    'title' => 'Review options',
                                    'text' => 'Review potential engagement options.',
                                ],
                                [
                                    'title' => 'Discuss fit and scope',
                                    'text' => 'Discuss technical fit and scope.',
                                ],
                                [
                                    'title' => 'Agree responsibilities',
                                    'text' => 'Agree on responsibilities and next steps.',
                                ],
                                [
                                    'title' => 'Begin collaboration',
                                    'text' => 'Start after mutual approval.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'products',
                        [
                            'theme' => 'dk2',
                            'heading' => 'Products We Have Built',
                            'lead' => 'Alongside engineering services, TTT offers ready-to-deploy platforms for education, libraries, training and enterprise operations.',
                        ],
                    ],
                    [
                        'faq',
                        [
                            'theme' => 'wh',
                            'heading' => 'Frequently Asked Questions About Our Services',
                            'group' => 'services',
                        ],
                    ],
                    [
                        'cta',
                        [
                            'theme' => 'rd',
                            'heading' => 'Tell Us What You Need to Build',
                            'lead' => 'Share your preferred engagement model, technology stack, team requirements and timeline. We will help identify the information needed for the next conversation.',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                        ],
                    ],
                ],
            ],
            'about' => [
                'title' => 'About Us',
                'seo' => [
                    'About Thuan Thanh Tech | Vietnam Software Development Partner',
                    'Learn about Thuan Thanh Tech, our approach to software development collaboration and how we work with businesses exploring IT outsourcing in Vietnam.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'eyebrow' => 'ABOUT US',
                            'title' => 'About Thuan Thanh Tech',
                            'lead' => 'Thuan Thanh Tech is a Vietnam-based technology company focused on supporting businesses with software development and IT outsourcing needs.',
                            'variant' => 'default',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                            'terminal' => [
                                'command' => '3t offices --list',
                                'highlight' => '',
                                'checks' => [
                                    'Hanoi',
                                    'Ho Chi Minh City',
                                    'Bac Ninh',
                                ],
                            ],
                        ],
                    ],
                    [
                        'intro',
                        [
                            'theme' => 'wh',
                            'heading' => 'Engineering Collaboration Starts With Understanding Your Goals',
                            'lead' => 'We approach software development partnerships by first understanding the product, technical challenges, team structure and outcomes a client is working towards. Our goal is to establish a clear basis for collaboration before delivery begins.',
                            'illustration' => '1',
                        ],
                    ],
                    [
                        'process',
                        [
                            'theme' => 'dk',
                            'heading' => 'How We Approach Client Collaboration',
                            'variant' => 's4',
                            'steps' => [
                                [
                                    'title' => 'Understand the context',
                                    'text' => 'Discuss the business problem and technical requirements before proposing a delivery approach.',
                                ],
                                [
                                    'title' => 'Clarify responsibilities',
                                    'text' => 'Define ownership, communication routines and expectations across teams.',
                                ],
                                [
                                    'title' => 'Support collaboration',
                                    'text' => 'Work toward transparent discussions about priorities, progress and changes.',
                                ],
                                [
                                    'title' => 'Adapt to project needs',
                                    'text' => 'Review staffing or scope adjustments as business requirements evolve.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'company_glance',
                        [
                            'theme' => 'bl',
                            'heading' => 'Company at a Glance',
                            'facts' => [
                                [
                                    'label' => 'Year established',
                                    'value' => '[CONFIRM YEAR]',
                                ],
                                [
                                    'label' => 'Registered company name',
                                    'value' => '[CONFIRM LEGAL NAME]',
                                ],
                                [
                                    'label' => 'Headquarters / office',
                                    'value' => '[CONFIRM ADDRESS]',
                                ],
                                [
                                    'label' => 'Team size',
                                    'value' => '[CONFIRM CURRENT HEADCOUNT]',
                                ],
                                [
                                    'label' => 'Countries served',
                                    'value' => '[CONFIRM VERIFIED MARKETS]',
                                ],
                                [
                                    'label' => 'Languages supported',
                                    'value' => '[CONFIRM DELIVERY LANGUAGES]',
                                ],
                            ],
                        ],
                        false,
                    ],
                    [
                        'team',
                        [
                            'theme' => 'dk2',
                            'heading' => 'Meet the People Behind the Work',
                        ],
                    ],
                    [
                        'case_studies',
                        [
                            'theme' => 'wh',
                            'heading' => 'Our Work and Technical Experience',
                            'lead' => 'Explore approved project examples to understand the challenges addressed, technologies involved and scope of work delivered. Client identities and outcomes will only be shared where permission has been granted.',
                            'variant' => 'compact',
                            'limit' => 3,
                        ],
                    ],
                    [
                        'offices',
                        [
                            'theme' => 'dk',
                            'heading' => 'Where to Find Us',
                            'badge' => 'Notified with the Vietnam Ministry of Industry and Trade for online business activity.',
                            'link_label' => 'View careers',
                        ],
                    ],
                    [
                        'cta',
                        [
                            'theme' => 'rd',
                            'heading' => 'Explore a Potential Partnership',
                            'lead' => 'If you are evaluating software development partners in Vietnam, share your requirements and start a conversation with our team.',
                            'primary' => [
                                'label' => 'Get a Proposal',
                                'target' => 'contact',
                            ],
                            'secondary' => [
                                'label' => 'Book a Consultation',
                                'target' => 'contact#form',
                            ],
                        ],
                    ],
                ],
            ],
            'careers' => [
                'title' => 'Careers',
                'seo' => [
                    'Careers at Thuan Thanh Tech | Software Engineering Jobs',
                    'Explore career opportunities at Thuan Thanh Tech. Learn about our recruitment process and check current openings in software engineering and technology.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'eyebrow' => 'CAREERS',
                            'title' => 'Build Your Next Career Chapter at Thuan Thanh Tech',
                            'lead' => 'Interested in software engineering and technology careers? Explore our available roles and learn how to apply to Thuan Thanh Tech.',
                            'variant' => 'default',
                            'primary' => [
                                'label' => 'View Open Positions',
                                'target' => '#roles',
                            ],
                            'terminal' => [
                                'command' => '3t careers --open',
                                'highlight' => '',
                                'checks' => [
                                    'Roles reviewed',
                                    'Application path ready',
                                ],
                            ],
                        ],
                    ],
                    [
                        'intro',
                        [
                            'theme' => 'wh',
                            'heading' => 'Explore Life and Work at Thuan Thanh Tech',
                            'lead' => 'We believe candidates should have clear information about responsibilities, team expectations and the recruitment process. Learn more about our workplace through verified employee stories and role descriptions.',
                            'illustration' => '4',
                        ],
                    ],
                    [
                        'job_facts',
                        [
                            'theme' => 'dk',
                            'heading' => 'What Candidates Should Know',
                            'facts' => [
                                [
                                    'title' => 'Working location',
                                    'text' => '[CONFIRM OFFICE / REMOTE POLICY]',
                                ],
                                [
                                    'title' => 'Employment type',
                                    'text' => '[CONFIRM CONTRACT TYPES]',
                                ],
                                [
                                    'title' => 'Working hours',
                                    'text' => '[CONFIRM SCHEDULE]',
                                ],
                                [
                                    'title' => 'Benefits',
                                    'text' => '[CONFIRM APPROVED BENEFITS]',
                                ],
                                [
                                    'title' => 'Training and development',
                                    'text' => '[CONFIRM PROGRAMMES]',
                                ],
                            ],
                        ],
                        false,
                    ],
                    [
                        'job_list',
                        [
                            'theme' => 'wh',
                            'heading' => 'Current Job Openings',
                            'empty_text' => 'There are no published openings listed here at the moment. Please check this page for updates.',
                        ],
                    ],
                    [
                        'process_intro',
                        [
                            'theme' => 'dk2',
                            'heading' => 'Our Recruitment Process',
                            'lead' => 'The steps for each role will be explained during recruitment. Your recruiter can clarify interview stages, assessments and expected next steps.',
                        ],
                    ],
                    [
                        'apply_form',
                        [
                            'theme' => 'bl',
                            'heading' => 'Ready to Apply?',
                            'lead' => 'Name and email are enough to start. Review the requirements for your chosen position and submit the requested information.',
                            'success' => 'We have received your application.',
                        ],
                    ],
                    [
                        'faq',
                        [
                            'theme' => 'wh',
                            'heading' => 'Careers FAQ',
                            'group' => 'careers',
                        ],
                    ],
                ],
            ],
            'blog' => [
                'title' => 'Blog',
                'seo' => [
                    'Software Outsourcing Insights & News | Thuan Thanh Tech',
                    'Read practical articles on software outsourcing, offshore development, dedicated teams, engineering collaboration and technology from Thuan Thanh Tech.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'title' => 'Software Outsourcing Insights, Engineering Guides and Company News',
                            'lead' => 'Explore practical perspectives on software development partnerships, engineering team models, technology decisions and updates from Thuan Thanh Tech.',
                            'variant' => 'small',
                        ],
                    ],
                    [
                        'blog_listing',
                        [
                            'theme' => 'wh',
                            'featured_label' => 'Featured',
                            'empty_text' => 'No articles in this view yet.',
                        ],
                    ],
                    [
                        'newsletter',
                        [
                            'theme' => 'bl',
                            'heading' => 'Get new articles by email.',
                            'lead' => 'One useful email at a time. Unsubscribe whenever you like.',
                            'success' => 'Thank you. You’re on the list.',
                        ],
                    ],
                ],
            ],
            'contact' => [
                'title' => 'Contact',
                'seo' => [
                    'Contact Thuan Thanh Tech | Discuss Your Software Project',
                    'Contact Thuan Thanh Tech to discuss software outsourcing, dedicated development teams, staff augmentation or your next software development project.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'title' => 'Let’s Talk About Your Software Development Needs',
                            'lead' => 'Tell us about your project, technical requirements and preferred collaboration model. We will review your enquiry and discuss the next steps.',
                            'variant' => 'small',
                        ],
                    ],
                    [
                        'contact_form',
                        [
                            'theme' => 'dk2',
                            'heading' => 'Share Your Requirements',
                            'lead' => 'Two fields are enough to start. Add more detail if you like.',
                            'success' => 'Thank you for contacting Thuan Thanh Tech. Your enquiry has been submitted.',
                            'call' => [
                                'heading' => 'Prefer to talk first?',
                                'text' => 'Book a consultation and speak with our team directly.',
                                'button' => 'Book a Consultation',
                            ],
                            'after' => [
                                'heading' => 'What Happens After You Contact Us?',
                                'text' => 'We review the information you provide and follow up using the contact details in your enquiry.',
                            ],
                            'channels_heading' => 'Other Ways to Reach Us',
                        ],
                    ],
                    [
                        'faq',
                        [
                            'theme' => 'wh',
                            'heading' => 'Contact FAQ',
                            'group' => 'contact',
                        ],
                    ],
                ],
            ],
            'privacy' => [
                'title' => 'Privacy Policy',
                'draft' => true,
                'seo' => [
                    'Privacy Policy | Thuan Thanh Tech',
                    'How Thuan Thanh Tech collects, uses and protects personal data submitted through this website.',
                ],
                'sections' => [
                    [
                        'hero',
                        [
                            'title' => 'Privacy Policy',
                            'variant' => 'small',
                        ],
                    ],
                    [
                        'rich_text',
                        [
                            'theme' => 'wh',
                            'html' => '<p>[Privacy policy text to be provided by Thuan Thanh Tech before publication.]</p>',
                        ],
                    ],
                ],
            ],
        ];
    }
}
