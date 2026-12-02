import ApplyForm from './ApplyForm.vue';
import BlogListing from './BlogListing.vue';
import CallToAction from './CallToAction.vue';
import Capabilities from './Capabilities.vue';
import CaseStudies from './CaseStudies.vue';
import CompanyGlance from './CompanyGlance.vue';
import ContactForm from './ContactForm.vue';
import EngagementModels from './EngagementModels.vue';
import FaqList from './FaqList.vue';
import FeaturedPosts from './FeaturedPosts.vue';
import Hero from './Hero.vue';
import Industries from './Industries.vue';
import Intro from './Intro.vue';
import JobFacts from './JobFacts.vue';
import JobList from './JobList.vue';
import Newsletter from './Newsletter.vue';
import Offices from './Offices.vue';
import Process from './Process.vue';
import ProcessIntro from './ProcessIntro.vue';
import QuickContact from './QuickContact.vue';
import Products from './Products.vue';
import RichText from './RichText.vue';
import ServicesDetail from './ServicesDetail.vue';
import Team from './Team.vue';
import TechMarquee from './TechMarquee.vue';
import Technologies from './Technologies.vue';
import ValueProp from './ValueProp.vue';
import Values from './Values.vue';

/** Section type key (App\\Sections\\Types) → Vue component. */
export const sectionComponents = {
    hero: Hero,
    tech_marquee: TechMarquee,
    engagement_models: EngagementModels,
    capabilities: Capabilities,
    industries: Industries,
    process: Process,
    process_intro: ProcessIntro,
    value_prop: ValueProp,
    intro: Intro,
    case_studies: CaseStudies,
    featured_posts: FeaturedPosts,
    cta: CallToAction,
    services_detail: ServicesDetail,
    technologies: Technologies,
    products: Products,
    faq: FaqList,
    company_glance: CompanyGlance,
    team: Team,
    offices: Offices,
    job_facts: JobFacts,
    job_list: JobList,
    apply_form: ApplyForm,
    blog_listing: BlogListing,
    newsletter: Newsletter,
    contact_form: ContactForm,
    quick_contact: QuickContact,
    rich_text: RichText,
    values: Values,
};
