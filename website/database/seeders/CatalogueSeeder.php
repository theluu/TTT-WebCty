<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Industry;
use App\Models\Office;
use App\Models\Product;
use App\Models\Service;
use App\Models\Technology;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        Service::firstOrCreate(['slug' => 'staff-augmentation'], [
            'title' => $this->en('IT Staff Augmentation'),
            'short_title' => $this->en('Staff Augmentation'),
            'tagline' => $this->en('IT staff augmentation'),
            'summary' => $this->en('Extend your existing engineering team with additional development capacity while keeping product direction and day-to-day management in-house.'),
            'excerpt' => $this->en('Add engineering capacity to an existing team while your organisation maintains product ownership and day-to-day delivery direction.'),
            'best_for' => $this->en('Teams with established technical leadership that need specific skills or additional capacity.'),
            'discuss' => $this->en('Discuss roles, skill requirements, team integration, reporting and engagement duration.'),
            'visual' => 'staff',
            'visual_label' => $this->en('Staff Augmentation'),
            'color' => 'c1',
            'sort_order' => 1,
            ...$this->published(),
        ]);

        Service::firstOrCreate(['slug' => 'dedicated-development-teams'], [
            'title' => $this->en('Dedicated Development Teams'),
            'short_title' => $this->en('Dedicated Development Team'),
            'tagline' => $this->en('Dedicated development teams'),
            'summary' => $this->en('Build a focused development team around your product roadmap, collaboration preferences and ongoing engineering requirements.'),
            'excerpt' => $this->en('Explore a team-based engagement for ongoing software development with a collaboration model aligned to your roadmap.'),
            'best_for' => $this->en('Organisations with a continuing backlog or a product requiring sustained engineering attention.'),
            'discuss' => $this->en('Define team composition, responsibilities, governance and delivery expectations together.'),
            'visual' => 'dedicated',
            'visual_label' => $this->en('Dedicated Team'),
            'color' => 'c2',
            'sort_order' => 2,
            ...$this->published(),
        ]);

        Service::firstOrCreate(['slug' => 'project-based-development'], [
            'title' => $this->en('Project-Based Software Development'),
            'short_title' => $this->en('Project-Based Development'),
            'tagline' => $this->en('Project-based development'),
            'summary' => $this->en('Discuss a defined software project with agreed scope, deliverables, milestones and responsibilities before development begins.'),
            'excerpt' => $this->en('Discuss software delivery around a defined business problem, agreed project scope and planned milestones.'),
            'best_for' => $this->en('Projects with clear objectives, boundaries and acceptance requirements.'),
            'discuss' => $this->en('Confirm discovery, scope, pricing model, deliverables and ownership before engagement.'),
            'visual' => 'project',
            'visual_label' => $this->en('Project-Based'),
            'color' => 'c3',
            'sort_order' => 3,
            ...$this->published(),
        ]);

        Product::firstOrCreate(['slug' => 'iet-edu-electronic-contact-book'], [
            'anchor' => 'contact-book',
            'title' => $this->en('Electronic Contact Book (IET-EDU)'),
            'tagline' => $this->en('Education | School and family communication'),
            'excerpt' => $this->en('Keeps schools and parents connected on each student’s learning and conduct, by phone and online, without waiting for the next parents’ meeting.'),
            'built_for' => $this->en('schools that need timely, two-way communication with families.'),
            'highlights' => $this->en(['Automatic SMS and email updates to parents', 'Scores, exam and timetable changes, school notices', 'Web access for parents and teachers', 'Each parent sees only their own child’s information', 'Schools choose what to send and when', 'Website integration']),
            'tags' => $this->en(['Deployed in schools in Hanoi and other provinces']),
            'visual' => 'education',
            'visual_label' => $this->en('Education'),
            'sort_order' => 1,
            ...$this->published(),
        ]);

        Product::firstOrCreate(['slug' => '3t-elib-digital-library'], [
            'anchor' => 'elib',
            'title' => $this->en('3T-Elib Digital Library'),
            'tagline' => $this->en('Libraries | Digital documents'),
            'excerpt' => $this->en('An integrated library platform that manages everything from printed collections to digital documents and electronic publishing, with fast search across all of it.'),
            'built_for' => $this->en('university and college libraries, multi-field information centres, research institutes, schools and other organisations.'),
            'highlights' => $this->en(['Acquisition, cataloguing and search', 'Circulation and reader management', 'Stock, periodicals and access control', 'Reports and statistics', 'Digital document editing and circulation', 'Web portal with CMS']),
            'tags' => $this->en(['MARC21', 'ISO 2709', 'Dublin Core', 'Z39.50', 'SIP2', 'Barcode and RFID', 'SSO']),
            'visual' => 'library',
            'visual_label' => $this->en('Library'),
            'sort_order' => 2,
            ...$this->published(),
        ]);

        Product::firstOrCreate(['slug' => '3t-elearning-lms'], [
            'anchor' => 'elearning',
            'title' => $this->en('3T Elearning (LMS)'),
            'tagline' => $this->en('Training | Learning management system'),
            'excerpt' => $this->en('A secure, multimedia learning platform that helps organisations run and track training online, with built-in tools to keep assessments honest.'),
            'built_for' => $this->en('businesses and institutions that want to strengthen their training programmes.'),
            'highlights' => $this->en(['Face recognition at login and during tests', 'Online tests with shuffled questions', 'Individual or bulk user registration by CSV', 'Role-based permissions', 'Training progress reports', 'Multi-format content (HTML, MP4 and more)', 'Works on PC, smartphone and tablet', 'API and single sign-on integration']),
            'tags' => $this->en(['iOS and Android', 'SSO', 'API integration']),
            'visual' => 'training',
            'visual_label' => $this->en('Training'),
            'sort_order' => 3,
            ...$this->published(),
        ]);

        Product::firstOrCreate(['slug' => '3t-erp'], [
            'anchor' => 'erp',
            'title' => $this->en('3T-ERP'),
            'tagline' => $this->en('Enterprise | Resource planning'),
            'excerpt' => $this->en('One connected system for finance, sales, supply, production and people, so every department works from the same data and managers see the whole business in real time.'),
            'built_for' => $this->en('companies replacing scattered tools with a single, standardised way of working.'),
            'highlights' => $this->en(['Finance and accounting', 'Sales and distribution', 'Purchasing and stock control', 'Production planning and control', 'Project and service management', 'Human resources', 'Management reporting', 'Tax reports']),
            'tags' => $this->en(['Modular', 'Remote access on desktop and mobile', 'A foundation for digital transformation']),
            'visual' => 'enterprise',
            'visual_label' => $this->en('Enterprise'),
            'sort_order' => 4,
            ...$this->published(),
        ]);

        foreach ([
            ['java', 'Java', 'Backend systems, APIs and application development.', ['Java', 'Spring Boot'], 'c1'],
            ['front-end-development', 'Front-End Development', 'Web interfaces and user-facing application experiences.', ['JavaScript', 'TypeScript', 'React', 'Angular'], 'c2'],
            ['react-native', 'React Native', 'Cross-platform mobile application development.', ['React'], 'c3'],
            ['shopify', 'Shopify', 'E-commerce storefront and integration requirements.', ['Shopify'], 'c1'],
            ['ai', 'AI', 'Potential AI-related engineering and automation needs.', [], 'c2'],
            ['qa-testing', 'QA & Testing', 'Software quality assurance and testing requirements.', [], 'c3'],
        ] as $i => [$slug, $name, $description, $logos, $color]) {
            Technology::firstOrCreate(['slug' => $slug], [
                'name' => $this->en($name),
                'description' => $this->en($description),
                'logos' => $logos,
                'color' => $color,
                'sort_order' => $i + 1,
                'is_active' => true,
                'published_locales' => ['en'],
            ]);
        }

        foreach ([
            ['banking', 'Banking', 'Backend, integration and data-heavy engineering needs.'],
            ['fintech', 'Fintech', 'Platform, payments and product engineering needs.'],
            ['data', 'Data', 'Data platform, pipeline and analytics needs.'],
            ['e-commerce', 'E-commerce', 'Storefront, Shopify and integration needs.'],
        ] as $i => [$slug, $name, $description]) {
            Industry::firstOrCreate(['slug' => $slug], [
                'name' => $this->en($name),
                'description' => $this->en($description),
                'sort_order' => $i + 1,
                'is_active' => true,
                'published_locales' => ['en'],
            ]);
        }

        if (Faq::count() === 0) {
            foreach ([
                ['services', 'What is the difference between staff augmentation and a dedicated team?', 'Staff augmentation adds capacity to your existing team, typically under your management. A dedicated team is organised around a longer-term delivery need and requires an agreed team structure and governance model.', true],
                ['services', 'Can we start with one engineer?', 'Team size and individual engineer availability depend on the skills required and the proposed engagement. Contact us to confirm suitable options.', true],
                ['services', 'How do you determine project pricing?', 'Pricing depends on engagement model, team composition, technical scope and delivery requirements. Request a discussion for a proposal tailored to your needs.', true],
                ['services', 'Can your engineers work with our existing tools?', 'Share your development workflow and collaboration tools during discovery so compatibility and onboarding requirements can be reviewed.', true],
                ['services', 'Which technologies do you support?', 'We work across Java, front-end development, React Native, Shopify, AI, and QA and testing. Please confirm current capability and availability with our team.', true],
                ['contact', 'What information should I include in my enquiry?', 'Include the project goal, relevant technology stack, preferred engagement model, approximate team size and timeline, if known.', true],
                ['contact', 'Can I discuss a project before choosing an engagement model?', 'Yes. Select “Not Sure Yet” and describe your requirements so the conversation can start with your needs.', true],
                ['careers', 'Can I apply if no suitable role is currently listed?', '[CONFIRM WHETHER GENERAL APPLICATIONS ARE ACCEPTED AND PROVIDE APPROVED CHANNEL]', false],
                ['careers', 'Do you offer remote or hybrid positions?', 'Work arrangements depend on the position. Refer to each published job description for confirmed details.', true],
            ] as $i => [$group, $question, $answer, $active]) {
                // Inactive = answer still a placeholder in the design, awaiting confirmation.
                Faq::create([
                    'group' => $group,
                    'question' => $this->en($question),
                    'answer' => $this->en($answer),
                    'sort_order' => $i + 1,
                    'is_active' => $active,
                    'published_locales' => ['en'],
                ]);
            }
        }

        if (Office::count() === 0) {
            foreach ([
                ['Hanoi', 'Hanoi', '9 Nguyen Xien, Thanh Xuan District'],
                ['Ho Chi Minh City', 'Ho Chi Minh City', '54/8A Nguyen Binh Khiem, District 1'],
                ['Bac Ninh', 'Bac Ninh', 'Bui Xa, Ninh Xa, Thuan Thanh'],
            ] as $i => [$name, $city, $address]) {
                Office::create([
                    'name' => $this->en($name),
                    'city' => $city,
                    'address' => $this->en($address),
                    'sort_order' => $i + 1,
                    'is_active' => true,
                    'published_locales' => ['en'],
                ]);
            }
        }
    }
}
