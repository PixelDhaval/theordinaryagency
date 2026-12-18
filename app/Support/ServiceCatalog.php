<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

/**
 * The seven service pages, grouped into three segments. Copy mirrors content/pages/services/*.md.
 * Text fields that may contain links or emphasis are written in inline Markdown and rendered with
 * Str::inlineMarkdown(), so keep them to **bold** and [links](/path).
 *
 * @phpstan-type Service array{
 *     slug: string, name: string, segment: string, heading: string, accent: string, meta_title: string,
 *     meta_description: string, summary: string, hub_summary: string, hub_points: list<string>, scenario: string,
 *     intro: string, graphic: array{word: string, nodes: list<string>},
 *     explainer: array{title: string, items: list<array{label: string, text: string}>, note: string|null}|null,
 *     included: list<string>, audience: list<array{label: string, text: string}>,
 *     sections: list<array{title: string, paragraphs: list<string>, points: list<string>}>,
 *     cost_drivers: list<array{label: string, text: string}>, process: list<array{title: string, text: string}>,
 *     faq: list<array{question: string, answer: string}>, related: array{slug: string, heading: string, text: string},
 *     cta: string
 * }
 */
class ServiceCatalog
{
    /**
     * @return array<string, array{name: string, description: string}>
     */
    public static function segments(): array
    {
        return [
            'websites' => [
                'name' => 'Websites & Commerce',
                'description' => 'Get online, get found, and sell.',
            ],
            'software' => [
                'name' => 'Business Software',
                'description' => 'Systems that run the business.',
            ],
            'growth' => [
                'name' => 'Growth',
                'description' => 'Be found by the people searching for you.',
            ],
        ];
    }

    /**
     * @return Collection<int, Fluent<string, mixed>>
     */
    public static function all(): Collection
    {
        return collect(self::services())->map(fn (array $service): Fluent => new Fluent($service));
    }

    /**
     * Services keyed by segment, in segment order.
     *
     * @return Collection<string, Collection<int, Fluent<string, mixed>>>
     */
    public static function bySegment(): Collection
    {
        $services = self::all();

        return collect(self::segments())
            ->map(fn (array $segment, string $key) => $services->where('segment', $key)->values());
    }

    /**
     * @return Fluent<string, mixed>|null
     */
    public static function find(string $slug): ?Fluent
    {
        return self::all()->firstWhere('slug', $slug);
    }

    /**
     * Retired design-service slugs and where each now permanently redirects.
     *
     * @return array<string, string>
     */
    public static function retiredSlugs(): array
    {
        return [
            'branding' => '/services',
            'packaging-design' => '/services',
            'pitch-deck-design' => '/services',
            'social-media-design' => '/services',
            'brochure-design' => '/services',
            'ui-ux-design' => '/services/website-development',
        ];
    }

    /**
     * @return list<Service>
     */
    private static function services(): array
    {
        return [
            [
                'slug' => 'website-development',
                'name' => 'Website Development',
                'segment' => 'websites',
                'heading' => 'Website development',
                'accent' => 'services',
                'meta_title' => 'Website Development Services in India | The Ordinary Agency',
                'meta_description' => 'Custom, fast, search-ready websites designed and built in-house by one studio, from first wireframe to launch. Tell us about your project.',
                'summary' => 'Fast, search-ready websites built on code you own.',
                'hub_summary' => 'Custom websites designed and developed by one team: fast, accessible, easy to find on Google, and built on code you own.',
                'hub_points' => ['Design and development in-house', 'SEO and performance built in at launch', 'Redirects that protect existing rankings'],
                'scenario' => 'Launching or rebuilding a website',
                'intro' => 'Website development, for us, means designing and building your site in one place, with one team. The site that launches is the site that was designed: fast, accessible, easy to find on Google, and built on code you own.',
                'graphic' => ['word' => 'Web', 'nodes' => ['Structure', 'Design', 'Build', 'Launch']],
                'explainer' => [
                    'title' => 'Website, CMS or online store: which build fits?',
                    'items' => [
                        ['label' => 'Website development', 'text' => 'A fast, considered site where the content rarely changes. That’s this page.'],
                        ['label' => 'CMS website', 'text' => 'A site your team updates every week: blogs, case studies, landing pages. See [CMS website development](/services/cms-website-development).'],
                        ['label' => 'Online store', 'text' => 'You sell products online with payments, shipping and inventory. See [e-commerce development](/services/ecommerce-development).'],
                    ],
                    'note' => 'Not sure? Most projects are a mix, and we’ll tell you on the first call which one yours is.',
                ],
                'included' => [
                    'Sitemap, page structure and content planning',
                    'Interface design for desktop and mobile',
                    'Front-end and back-end development',
                    'On-page SEO set up at launch: titles, meta, schema, sitemap and clean URLs',
                    'Performance work: image optimisation, font loading and Core Web Vitals checks',
                    'Analytics and enquiry tracking',
                    'Launch, hosting setup and a handover walkthrough',
                ],
                'audience' => [
                    ['label' => 'A business launching its first proper website', 'text' => 'not a template it will outgrow in a year.'],
                    ['label' => 'A company whose current site is slow, dated or hard to find', 'text' => 'and needs a rebuild that doesn’t lose what already ranks.'],
                    ['label' => 'Teams abroad looking for an Indian studio', 'text' => 'that designs and develops under one roof.'],
                ],
                'sections' => [
                    [
                        'title' => 'How we build',
                        'paragraphs' => [
                            'We design and develop in-house, so nothing gets lost between a mock-up and the browser. Our core stack is **Laravel** on the server, with server-rendered pages that search engines and AI assistants can read without running JavaScript, and **Tailwind CSS** and **GSAP** for the interface and motion. This website is built the same way, so you can judge the result for yourself.',
                            'Speed and search are part of the build, not a later add-on. Every page ships with its own title, description, canonical URL and structured data. Images are compressed and sized, and the site is checked against Google’s Core Web Vitals before launch.',
                        ],
                        'points' => [],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Unique page templates', 'text' => 'a site with five distinct layouts costs less than one with fifteen, even if the page count is the same.'],
                    ['label' => 'Content', 'text' => 'whether we write and structure the copy, or you supply it ready to go.'],
                    ['label' => 'Integrations', 'text' => 'booking, CRM, payment or newsletter connections each add build and testing time.'],
                    ['label' => 'Motion and interaction', 'text' => 'considered scroll animation is part of how we design, but heavy custom interaction adds time.'],
                    ['label' => 'Migration', 'text' => 'redirecting and checking a large existing site takes longer than launching fresh.'],
                ],
                'process' => [
                    ['title' => 'Discovery', 'text' => 'We learn your business, audience and goals, and audit what you have today, including the pages that already bring in traffic.'],
                    ['title' => 'Structure & Design', 'text' => 'We plan the sitemap and page content, then design the key pages for mobile and desktop.'],
                    ['title' => 'Build', 'text' => 'We develop the site, wire up forms and analytics, and set up SEO foundations as we go.'],
                    ['title' => 'Launch & Handover', 'text' => 'We test across devices, set up redirects from old URLs, go live, and walk your team through everything.'],
                ],
                'faq' => [
                    ['question' => 'How much does website development cost?', 'answer' => 'Cost depends on the number of unique page templates, whether you need a CMS, integrations (CRM, payments, booking), how much content we write versus you supply, and the amount of custom motion. We give a fixed quote after a short call rather than a generic price list.'],
                    ['question' => 'How long does a website take?', 'answer' => 'Timelines depend mostly on scope and how quickly content and feedback come back. We agree a schedule with milestones before work starts.'],
                    ['question' => 'Who owns the website and the code?', 'answer' => 'You do. On final payment you get the source code, the hosting access and every account in your name.'],
                    ['question' => 'Will my new site keep my Google rankings?', 'answer' => 'A redesign can lose rankings if URLs change without redirects. We map every old URL that gets traffic to its new home with permanent (301) redirects, and check Search Console after launch.'],
                    ['question' => 'Do you handle hosting and maintenance?', 'answer' => 'Yes. We can set up hosting in your name and offer ongoing maintenance, or hand everything to your own team.'],
                ],
                'related' => ['slug' => 'seo', 'heading' => 'Want it found, not just launched?', 'text' => 'Pair your build with SEO, so the site keeps growing after launch day.'],
                'cta' => 'Start your website project',
            ],
            [
                'slug' => 'cms-website-development',
                'name' => 'CMS Website Development',
                'segment' => 'websites',
                'heading' => 'CMS website development',
                'accent' => 'services',
                'meta_title' => 'CMS Website Development Services | The Ordinary Agency',
                'meta_description' => 'Websites your team can update without a developer: WordPress, custom Laravel admin panels or headless CMS. See which fits and start your build.',
                'summary' => 'Sites your team can update without a developer.',
                'hub_summary' => 'Websites built on a content management system your team actually enjoys using: WordPress, a custom Laravel admin, or headless.',
                'hub_points' => ['The right CMS for how you publish', 'Per-page SEO fields for editors', 'Content migration and training'],
                'scenario' => 'Waiting on a developer for every update',
                'intro' => 'CMS website development means building your site on a content management system, so your team can publish pages, posts and case studies without calling a developer. We pick the CMS that fits how you work, design the editing experience as carefully as the site, and hand over a system people actually enjoy using.',
                'graphic' => ['word' => 'CMS', 'nodes' => ['Draft', 'Review', 'Schedule', 'Publish']],
                'explainer' => [
                    'title' => 'WordPress, custom admin or headless?',
                    'items' => [
                        ['label' => 'WordPress', 'text' => 'Best when you want a familiar editor and a large plugin ecosystem. Trade-off: plugins need regular updates and security care.'],
                        ['label' => 'Custom Laravel admin', 'text' => 'Best when your content is structured and specific to your business. Trade-off: built for you, so there’s no plugin marketplace.'],
                        ['label' => 'Headless CMS', 'text' => 'Best when the same content feeds a website, an app and other channels. Trade-off: more moving parts and a higher build cost.'],
                    ],
                    'note' => 'We’ll recommend one on the first call, and tell you plainly if a simpler setup will do the job.',
                ],
                'included' => [
                    'Choosing the CMS: WordPress, a custom Laravel admin, or headless',
                    'Content modelling: the page types, fields and relationships your team needs',
                    'Website design and development on top of the CMS',
                    'Editor roles, drafts, scheduled publishing and image handling',
                    'Per-page SEO fields: title, description, social image and noindex controls',
                    'Migration of existing content and URLs',
                    'Editor training and written guides',
                ],
                'audience' => [
                    ['label' => 'Marketing teams that publish every week', 'text' => 'and are tired of waiting on a developer for every change.'],
                    ['label' => 'Businesses moving off an old or insecure CMS', 'text' => 'that need their content and rankings carried across safely.'],
                    ['label' => 'Companies with structured content', 'text' => '(case studies, listings, team pages, resources) that needs more than a page builder.'],
                ],
                'sections' => [
                    [
                        'title' => 'What a good editing experience includes',
                        'paragraphs' => [
                            'The CMS is the part of your website your team will use every day, so we design it, too. That means clear field labels, sensible defaults, image cropping that can’t break the layout, previews before publishing, and SEO fields that sit next to the content rather than in a hidden settings screen.',
                            'We run this setup ourselves. This website’s journal and case studies are managed in a custom admin panel built with **Laravel** and **Filament**, with scheduled publishing and per-page SEO overrides.',
                        ],
                        'points' => [],
                    ],
                    [
                        'title' => 'Built for manufacturers',
                        'paragraphs' => [
                            'For manufacturers, the content that matters is the product catalogue: categories, products, specifications and downloadable datasheets, each with its own enquiry. We model that catalogue in the CMS, so your team adds a new product the same day it’s ready to sell. See [websites for manufacturers](/industries/manufacturing).',
                        ],
                        'points' => [],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Number of content types', 'text' => 'pages, posts, case studies, team members and listings each need their own fields and templates.'],
                    ['label' => 'Platform', 'text' => 'WordPress is usually quickest to set up, a custom admin takes longer, and headless has the most moving parts.'],
                    ['label' => 'Migration volume', 'text' => 'moving hundreds of posts and media files, and mapping their URLs, is real work.'],
                    ['label' => 'Roles and workflow', 'text' => 'simple publishing is quick, while approval steps and multiple editor roles add build time.'],
                    ['label' => 'Multilingual content', 'text' => 'each extra language multiplies templates, content and SEO set-up.'],
                ],
                'process' => [
                    ['title' => 'Discovery & Content Audit', 'text' => 'We review what you publish, who publishes it, and what slows them down.'],
                    ['title' => 'Content Model & Design', 'text' => 'We define page types and fields, then design the site and the editing screens together.'],
                    ['title' => 'Build & Migrate', 'text' => 'We build the site and CMS, move existing content across, and redirect old URLs.'],
                    ['title' => 'Train & Hand Over', 'text' => 'Your team gets training, a written guide, and full admin access.'],
                ],
                'faq' => [
                    ['question' => 'Can I really edit the site myself?', 'answer' => 'Yes. That’s the point of a CMS. Text, images, pages, posts and SEO fields are all editable without code. Layout changes beyond the templates we design are a developer task.'],
                    ['question' => 'Can you move my content from my current CMS?', 'answer' => 'Yes. We migrate pages, posts and media, keep URLs where possible, and set up 301 redirects where they change.'],
                    ['question' => 'Is WordPress secure?', 'answer' => 'WordPress is as secure as its upkeep. We keep plugins to a minimum, use maintained ones only, and offer update plans. If that upkeep isn’t realistic for you, a custom admin may be the better fit.'],
                    ['question' => 'Will the CMS handle SEO?', 'answer' => 'Every page gets editable titles, descriptions, social images and indexing controls, plus an automatic XML sitemap.'],
                    ['question' => 'Do you provide training?', 'answer' => 'Yes, a live walkthrough for your editors plus a short written guide they can come back to.'],
                    ['question' => 'Do you build CMS websites for businesses in Ahmedabad?', 'answer' => 'Yes. We’re [based in Ahmedabad](/website-development-company-ahmedabad) and meet clients across the city, Gandhinagar and the nearby industrial estates. For manufacturers, we build [catalogue websites](/industries/manufacturing) with spec sheets and an enquiry on every product.'],
                ],
                'related' => ['slug' => 'seo', 'heading' => 'Publishing a lot?', 'text' => 'Pair your CMS with an SEO content strategy, so every post has a job to do.'],
                'cta' => 'Start your CMS website',
            ],
            [
                'slug' => 'ecommerce-development',
                'name' => 'E-commerce Development',
                'segment' => 'websites',
                'heading' => 'E-commerce website',
                'accent' => 'development',
                'meta_title' => 'Ecommerce Website Development in India | The Ordinary Agency',
                'meta_description' => 'Shopify, WooCommerce or fully custom online stores, designed for conversion and built for Indian payments, GST and shipping. Start your store.',
                'summary' => 'Shopify, WooCommerce or custom stores built for Indian payments and GST.',
                'hub_summary' => 'Online stores that are easy to buy from and easy to run, on the platform that fits your catalogue, not the one that’s easiest for us.',
                'hub_points' => ['Shopify, WooCommerce or custom', 'UPI, COD, GST invoices and shipping', 'Inventory and accounting integrations'],
                'scenario' => 'Selling products online',
                'intro' => 'E-commerce development is building an online store that’s easy to buy from and easy to run. We design and develop stores on Shopify, WooCommerce or fully custom code, set up for Indian payments, GST invoices and shipping, and recommend the platform that fits your catalogue, not the one that’s easiest for us.',
                'graphic' => ['word' => 'Store', 'nodes' => ['Browse', 'Product', 'Checkout', 'Fulfil']],
                'explainer' => [
                    'title' => 'Shopify, WooCommerce or custom?',
                    'items' => [
                        ['label' => 'Shopify', 'text' => 'Best when you want to launch fast and focus on selling. Watch out: monthly fees and app costs add up, and deep customisation is limited.'],
                        ['label' => 'WooCommerce', 'text' => 'Best when you already run WordPress, or want content and commerce together. Watch out: hosting and plugin upkeep are on you.'],
                        ['label' => 'Custom (Laravel)', 'text' => 'Best when your pricing, catalogue or workflow doesn’t fit a template, like B2B pricing or configurators. Watch out: higher build cost, worth it only when off-the-shelf rules genuinely don’t fit.'],
                    ],
                    'note' => 'For most new D2C brands, Shopify is enough, and we’ll say so.',
                ],
                'included' => [
                    'Platform recommendation and setup',
                    'Storefront design: home, collection, product, cart and checkout',
                    'Product catalogue setup, variants and filters',
                    'Payment gateways, including UPI, cards and cash on delivery where supported',
                    'GST-ready invoices, tax settings and shipping rules',
                    'Courier, inventory and accounting integrations',
                    'Product-page SEO, schema and site speed',
                    'Analytics and conversion tracking',
                ],
                'audience' => [
                    ['label' => 'D2C brands launching online', 'text' => 'or moving off a marketplace-only model.'],
                    ['label' => 'Retailers and wholesalers', 'text' => 'that need online orders to sync with stock and accounts.'],
                    ['label' => 'Existing stores that are slow or converting poorly', 'text' => 'and need a redesign without losing their product rankings.'],
                ],
                'sections' => [
                    [
                        'title' => 'Built for selling in India',
                        'paragraphs' => [
                            'Indian stores have needs that global templates often skip: UPI and cash-on-delivery at checkout, GST-compliant invoices, pin-code serviceability, and courier aggregators. We plan these from day one, so the checkout works for the way your customers actually pay.',
                            'Your store also has to talk to the rest of the business. We connect orders to inventory and accounting, and if you need more, to an [ERP](/services/erp-development).',
                        ],
                        'points' => [],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Platform', 'text' => 'a Shopify theme build is usually fastest, and a custom store costs the most.'],
                    ['label' => 'Catalogue size and complexity', 'text' => 'variants, bundles, B2B price lists and filters all add work.'],
                    ['label' => 'Integrations', 'text' => 'every connection to couriers, inventory, accounting or an ERP needs building and testing.'],
                    ['label' => 'Migration', 'text' => 'moving products, customers, orders and URLs from an existing store.'],
                    ['label' => 'Custom features', 'text' => 'configurators, subscriptions or marketplace features go beyond a standard store.'],
                ],
                'process' => [
                    ['title' => 'Discovery', 'text' => 'We look at your catalogue, customers, margins and operations, and choose the platform.'],
                    ['title' => 'Design', 'text' => 'We design the storefront around the product page and checkout, where most sales are won or lost.'],
                    ['title' => 'Build & Integrate', 'text' => 'We develop the store and connect payments, shipping, invoicing and stock.'],
                    ['title' => 'Launch & Optimise', 'text' => 'We test real orders end to end, launch, then review analytics to improve conversion.'],
                ],
                'faq' => [
                    ['question' => 'Which e-commerce platform should I use?', 'answer' => 'If you want to launch quickly with a standard catalogue, Shopify. If content and commerce live together on WordPress, WooCommerce. If your pricing or workflow is unusual, custom. We recommend one after seeing your catalogue.'],
                    ['question' => 'Can you migrate my existing store?', 'answer' => 'Yes. Products, customers and orders can usually be migrated, and we redirect old product URLs so search rankings carry across.'],
                    ['question' => 'Which payment gateways do you integrate?', 'answer' => 'We work with the major Indian gateways that support UPI, cards, net banking and wallets, and international gateways for cross-border stores. We confirm the right one for your business model.'],
                    ['question' => 'Can the store sync with my inventory or accounting software?', 'answer' => 'Yes. We integrate with your existing tools where they have an API, or build the connection into a custom ERP.'],
                    ['question' => 'Will my product pages rank on Google?', 'answer' => 'We build product and collection pages with unique titles, structured data and fast load times. Ongoing ranking work is covered by our [SEO service](/services/seo).'],
                ],
                'related' => ['slug' => 'erp-development', 'heading' => 'Selling across channels?', 'text' => 'Connect your store to an ERP so stock, orders and accounts stay in one place.'],
                'cta' => 'Start your online store',
            ],
            [
                'slug' => 'crm-development',
                'name' => 'CRM Development',
                'segment' => 'software',
                'heading' => 'Custom CRM',
                'accent' => 'development',
                'meta_title' => 'Custom CRM Development in India | The Ordinary Agency',
                'meta_description' => 'CRM software built around how your team actually sells: leads, pipeline, quotes and follow-ups in one place, with no per-seat fees. Talk to us.',
                'summary' => 'Leads, pipeline and follow-ups, built around how you sell.',
                'hub_summary' => 'Customer relationship software built around the way your team sells: leads, pipeline, quotes and follow-ups in one system you own.',
                'hub_points' => ['Lead capture from web, WhatsApp and email', 'Pipeline, tasks and reminders', 'No per-seat licence fees'],
                'scenario' => 'Losing track of leads and follow-ups',
                'intro' => 'Custom CRM development means building customer relationship software around the way your team actually sells, instead of bending your process to fit an off-the-shelf tool. You get leads, pipeline, quotes and follow-ups in one system you own, with no per-seat licence that grows every time you hire.',
                'graphic' => ['word' => 'CRM', 'nodes' => ['Lead', 'Pipeline', 'Quote', 'Won']],
                'explainer' => null,
                'included' => [
                    'Process mapping: how a lead moves from first contact to closed deal',
                    'Lead capture from your website, WhatsApp, email and ads',
                    'Pipeline boards, tasks and follow-up reminders',
                    'Quotes and proposals, with optional invoicing',
                    'Roles and permissions for sales, managers and admins',
                    'Dashboards and reports',
                    'Data migration from spreadsheets or your current CRM',
                    'Training, documentation and support',
                ],
                'audience' => [
                    ['label' => 'Sales teams running on spreadsheets and WhatsApp', 'text' => 'that are losing track of follow-ups.'],
                    ['label' => 'Businesses that have outgrown Zoho, HubSpot or Salesforce', 'text' => 'or are paying for seats and features they don’t use.'],
                    ['label' => 'Companies with an unusual sales process', 'text' => 'such as multi-step approvals, site visits or dealer networks, that off-the-shelf CRMs handle badly.'],
                ],
                'sections' => [
                    [
                        'title' => 'Custom CRM or an off-the-shelf tool?',
                        'paragraphs' => ['An off-the-shelf CRM is often the right first step. Consider custom when:'],
                        'points' => [
                            'Your team spends more time working around the CRM than in it',
                            'Per-seat pricing has become a significant monthly cost',
                            'You need the CRM tied closely to your own systems: website, ERP, billing or a customer portal',
                            'You want full ownership of your customer data and where it’s hosted',
                        ],
                    ],
                    [
                        'title' => 'How we build it',
                        'paragraphs' => [
                            'If none of the signals above apply, we’ll tell you to stay with Zoho or HubSpot and help you set it up properly. If they do, we build CRMs on **Laravel**, with admin interfaces in **Filament**, the same stack that runs this website’s admin panel.',
                            'That gives you a fast, secure web app that works on desktop and mobile browsers, with no app-store install. We start with the modules your team uses daily, such as leads, pipeline and follow-ups, and add the rest once the core is in use.',
                        ],
                        'points' => [],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Modules', 'text' => 'a lead-and-pipeline CRM is a focused build, and quotes, invoicing, support tickets and portals each add to it.'],
                    ['label' => 'Integrations', 'text' => 'website forms, WhatsApp, email, telephony and accounting each need an API connection.'],
                    ['label' => 'User roles', 'text' => 'simple teams need little set-up, while territories, approvals and dealer access take more.'],
                    ['label' => 'Data migration', 'text' => 'clean spreadsheets import quickly; years of duplicated data take longer to clean.'],
                    ['label' => 'Reporting', 'text' => 'standard dashboards are quick, and custom analytics take longer.'],
                ],
                'process' => [
                    ['title' => 'Discovery', 'text' => 'We sit with your sales team, map the real process, and list what the current tools get wrong.'],
                    ['title' => 'Design', 'text' => 'We design the screens your team will use most, and agree the first release.'],
                    ['title' => 'Build & Migrate', 'text' => 'We develop the CRM, import your existing data, and connect your lead sources.'],
                    ['title' => 'Roll Out & Improve', 'text' => 'We train the team, go live, and refine based on how people actually use it.'],
                ],
                'faq' => [
                    ['question' => 'How much does a custom CRM cost?', 'answer' => 'It depends on the number of modules, integrations and user roles, and how much data we migrate. Starting with a focused first release keeps the cost down. We quote after a discovery call.'],
                    ['question' => 'Can you move our data from spreadsheets or Zoho?', 'answer' => 'Yes. We clean, de-duplicate and import contacts, deals and history, and check the results with your team before go-live.'],
                    ['question' => 'Will it integrate with WhatsApp, email and our website?', 'answer' => 'Yes, where those services provide an API. Website forms, email and WhatsApp Business are common integrations.'],
                    ['question' => 'Who owns the CRM and the data?', 'answer' => 'You own the code and the data, hosted on infrastructure in your name.'],
                    ['question' => 'Can my team use it on their phones?', 'answer' => 'Yes. It’s a responsive web app that works in mobile browsers.'],
                ],
                'related' => ['slug' => 'erp-development', 'heading' => 'Running operations too?', 'text' => 'A CRM and an ERP built together share one customer record, from first enquiry to final invoice.'],
                'cta' => 'Talk to us about a CRM',
            ],
            [
                'slug' => 'erp-development',
                'name' => 'ERP Development',
                'segment' => 'software',
                'heading' => 'Custom ERP',
                'accent' => 'development',
                'meta_title' => 'Custom ERP Development in India | The Ordinary Agency',
                'meta_description' => 'ERP software shaped around your inventory, production and accounts, rolled out one module at a time so the business never stops. Talk to us.',
                'summary' => 'Inventory, production and accounts, rolled out one module at a time.',
                'hub_summary' => 'One system for inventory, purchasing, production, sales and accounts, shaped around how your company operates and rolled out in phases.',
                'hub_points' => ['Module-by-module rollout', 'GST-ready invoicing and reports', 'Integrations with Tally, stores and CRM'],
                'scenario' => 'Running operations on spreadsheets',
                'intro' => 'Custom ERP development is building one system for the core of your business (inventory, purchasing, production, sales and accounts) around how your company actually operates. We roll it out one module at a time, so the business keeps running while the new system takes over.',
                'graphic' => ['word' => 'ERP', 'nodes' => ['Purchase', 'Inventory', 'Dispatch', 'Accounts']],
                'explainer' => null,
                'included' => [
                    'Operations mapping across departments',
                    'Module design: inventory, purchase, sales, production, dispatch and accounts',
                    'Role-based access for owners, managers, staff and auditors',
                    'GST-ready invoicing and reports',
                    'Integrations with accounting software, e-commerce stores and your CRM',
                    'Data migration from spreadsheets and legacy software',
                    'Dashboards for owners',
                    'Training, documentation and ongoing support',
                ],
                'audience' => [
                    ['label' => 'Manufacturers, traders and distributors', 'text' => 'running on spreadsheets, Tally and phone calls.'],
                    ['label' => 'Growing businesses with several locations or warehouses', 'text' => 'that need one version of the truth.'],
                    ['label' => 'Companies whose current ERP is too rigid or too expensive', 'text' => 'to adapt to how they work.'],
                ],
                'sections' => [
                    [
                        'title' => 'Signs you’ve outgrown spreadsheets',
                        'paragraphs' => ['If two or more of these sound familiar, a focused ERP will usually pay for itself in time saved.'],
                        'points' => [
                            'Stock numbers differ depending on who you ask',
                            'Month-end closing takes days of reconciling sheets',
                            'Orders, dispatch and invoices are re-typed in more than one place',
                            'Only one or two people understand how the numbers fit together',
                            'You can’t see today’s position without making several phone calls',
                        ],
                    ],
                    [
                        'title' => 'Built one module at a time',
                        'paragraphs' => [
                            'Big-bang ERP rollouts are where most ERP projects go wrong. We start with the module that causes the most pain, often inventory or order-to-dispatch. We get it live and in daily use, then add the next. Every phase is useful on its own, and your team learns the system gradually.',
                            'We build on **Laravel** with **Filament** admin panels: web-based, secure, and usable from the office, the warehouse floor or a phone.',
                        ],
                        'points' => [],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Number of modules', 'text' => 'this is the biggest factor, which is why we price per phase.'],
                    ['label' => 'Locations and warehouses', 'text' => 'multi-location stock and transfers add complexity.'],
                    ['label' => 'Integrations', 'text' => 'accounting software, e-commerce stores, barcode scanners and e-invoicing portals.'],
                    ['label' => 'Data quality', 'text' => 'clean item and customer masters speed up migration, and messy ones need cleaning first.'],
                    ['label' => 'Users and approvals', 'text' => 'approval chains and fine-grained permissions take extra design and testing.'],
                ],
                'process' => [
                    ['title' => 'Discovery', 'text' => 'We walk through each department’s workflow and agree which module goes first.'],
                    ['title' => 'Design', 'text' => 'We design the screens and data model for the first phase, with your team reviewing.'],
                    ['title' => 'Build & Migrate', 'text' => 'We develop the module, migrate data, and run it alongside the old process until the numbers match.'],
                    ['title' => 'Go Live & Expand', 'text' => 'We switch over, train staff, then plan the next module.'],
                ],
                'faq' => [
                    ['question' => 'Custom ERP or Odoo, Tally or SAP Business One?', 'answer' => 'Packaged ERPs work well when your processes match their defaults. Custom makes sense when they don’t, or when licence and customisation costs exceed the cost of building exactly what you need. We’ll compare both honestly for your case.'],
                    ['question' => 'How much does a custom ERP cost?', 'answer' => 'Cost scales with the number of modules, users and integrations. A phased rollout spreads the cost and lets you stop after any phase that solves the problem. We quote per phase.'],
                    ['question' => 'Can it work with Tally or our accounting software?', 'answer' => 'Yes. We can sync data with your accounting software, or include accounting in the ERP itself.'],
                    ['question' => 'How do you migrate our existing data?', 'answer' => 'We import masters (items, customers, vendors) and opening balances, then run old and new in parallel until the figures reconcile.'],
                    ['question' => 'Is our data secure?', 'answer' => 'Access is role-based and every change is logged. The system is hosted on infrastructure in your name, with regular backups.'],
                ],
                'related' => ['slug' => 'ecommerce-development', 'heading' => 'Selling online too?', 'text' => 'Connect your ERP to your online store so stock and orders update themselves.'],
                'cta' => 'Talk to us about an ERP',
            ],
            [
                'slug' => 'saas-development',
                'name' => 'SaaS Development',
                'segment' => 'software',
                'heading' => 'SaaS development',
                'accent' => 'services',
                'meta_title' => 'SaaS Development Company for Founders | The Ordinary Agency',
                'meta_description' => 'From MVP scope to multi-tenant platform: we design and build SaaS products, including our own. Billing, admin and onboarding included. Talk to us.',
                'summary' => 'From MVP scope to a billable, multi-tenant platform.',
                'hub_summary' => 'Software customers sign up for and pay for, taken from first scope to a working, billable platform by a team that builds its own SaaS, too.',
                'hub_points' => ['MVP scoping and product design', 'Multi-tenancy, billing and admin', 'Proven on our own products'],
                'scenario' => 'Building a software product',
                'intro' => 'SaaS development is designing and building software that customers sign up for, log in to and pay for on subscription. We take products from first scope to a working, billable platform, and we know the territory because we build our own SaaS products, too.',
                'graphic' => ['word' => 'SaaS', 'nodes' => ['Sign up', 'Onboard', 'Use', 'Renew']],
                'explainer' => null,
                'included' => [
                    'Product scoping and MVP definition',
                    'UX and interface design for the product and its marketing site',
                    'Multi-tenant architecture, sign-up and onboarding',
                    'Subscription billing, plans and invoices',
                    'An admin panel for your team: users, accounts, plans and support',
                    'Integrations and APIs',
                    'Hosting, deployment, monitoring and backups',
                    'Post-launch iteration',
                ],
                'audience' => [
                    ['label' => 'Founders with a validated idea', 'text' => 'who need a team to design and build the first version.'],
                    ['label' => 'Businesses turning an internal tool into a product', 'text' => 'that other companies can subscribe to.'],
                    ['label' => 'Existing SaaS teams', 'text' => 'that need design and development capacity, or a rebuild of an early prototype.'],
                ],
                'sections' => [
                    [
                        'title' => 'We build our own SaaS, too',
                        'paragraphs' => [
                            'We don’t only build SaaS for clients. We design and build our own products: [FinZero](/products/finzero), accounting and invoicing software, and [The Vow Theory](/products/the-vow-theory), a digital wedding invitation and wedding website builder. Building them means we live with the same decisions we help founders make, from pricing pages and onboarding to billing edge cases and support.',
                        ],
                        'points' => [],
                    ],
                    [
                        'title' => 'What to build first',
                        'paragraphs' => ['A good MVP is small on purpose. We help you cut scope to:'],
                        'points' => [
                            '**The one job** your first customers will pay for',
                            '**Sign-up, onboarding and billing**, because a product people can’t pay for isn’t a business yet',
                            '**An admin panel**, so you can support customers without touching the database',
                            '**Basic analytics**, so you know what people actually use',
                        ],
                    ],
                    [
                        'title' => 'Architecture, in plain English',
                        'paragraphs' => [],
                        'points' => [
                            '**Multi-tenancy:** each customer’s data is kept separate, either in a shared database scoped by account or in separate databases where isolation matters more.',
                            '**Billing:** recurring payments through gateways that support Indian and international customers, with automatic invoices.',
                            '**Stack:** **Laravel** for the application and API, **Filament** for admin panels, and a front end chosen for the product. It’s mature, well documented and easy to hire for later.',
                        ],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'MVP scope', 'text' => 'every feature you cut from version one shortens the build.'],
                    ['label' => 'Tenancy and security needs', 'text' => 'shared-database tenancy is simpler than strict per-customer isolation.'],
                    ['label' => 'Billing complexity', 'text' => 'a single plan is quick, while usage-based pricing, seats and add-ons take longer.'],
                    ['label' => 'Integrations and APIs', 'text' => 'third-party connections and a public API each add build and testing time.'],
                    ['label' => 'Design depth', 'text' => 'a polished onboarding and marketing site take time, but they directly affect conversion.'],
                ],
                'process' => [
                    ['title' => 'Scope', 'text' => 'We define the MVP, user roles and success metrics, and agree what’s out of scope.'],
                    ['title' => 'Design', 'text' => 'We design the core flows and the marketing site, and test them with real users where possible.'],
                    ['title' => 'Build', 'text' => 'We develop in short cycles with a working build you can click through every couple of weeks.'],
                    ['title' => 'Launch & Iterate', 'text' => 'We deploy, monitor and keep improving based on what customers do.'],
                ],
                'faq' => [
                    ['question' => 'How long does it take to build a SaaS MVP?', 'answer' => 'It depends on scope. Cutting features is the fastest way to launch sooner. We agree a timeline once the MVP is defined.'],
                    ['question' => 'Single-tenant or multi-tenant?', 'answer' => 'Most B2B SaaS products start multi-tenant with data scoped per account. Separate databases make sense when customers need strict isolation. We choose based on your customers and compliance needs.'],
                    ['question' => 'How do subscriptions and billing work?', 'answer' => 'We integrate a payment gateway for recurring plans, trials, upgrades and invoices, and set it up for Indian and international customers.'],
                    ['question' => 'Who owns the code?', 'answer' => 'You own the code and the infrastructure accounts.'],
                    ['question' => 'Do you support the product after launch?', 'answer' => 'Yes. We offer ongoing development and maintenance, or a structured handover to your in-house team.'],
                ],
                'related' => ['slug' => 'seo', 'heading' => 'Need customers to find it?', 'text' => 'Launch with SEO built in, from the marketing site to the docs.'],
                'cta' => 'Talk to us about your SaaS',
            ],
            [
                'slug' => 'seo',
                'name' => 'SEO',
                'segment' => 'growth',
                'heading' => 'SEO',
                'accent' => 'services',
                'meta_title' => 'SEO Services: Technical SEO & Content | The Ordinary Agency',
                'meta_description' => 'Developer-led SEO: audits, technical fixes shipped in code, content strategy and AI search readiness. Honest reporting, no guarantees.',
                'summary' => 'Technical fixes shipped in code, content that answers real questions.',
                'hub_summary' => 'Developer-led SEO: we audit your site, fix the problems in the code ourselves, and plan content around what your customers actually search for.',
                'hub_points' => ['Technical SEO, fixed in code', 'Content strategy and AI search readiness', 'Migrations without lost rankings'],
                'scenario' => 'Not getting found on Google',
                'intro' => 'SEO services, the way we run them, are led by developers. We audit your site, then fix the problems in the code ourselves, and build a content plan around what your customers actually search for. That covers Google, and the AI assistants that now answer questions before anyone clicks a link.',
                'graphic' => ['word' => 'SEO', 'nodes' => ['Crawl', 'Index', 'Rank', 'Convert']],
                'explainer' => null,
                'included' => [
                    'A full technical SEO audit: crawling, indexing, speed, structured data and mobile',
                    'Technical fixes shipped in code, not just a list of recommendations',
                    'Keyword and search-intent research',
                    'Site structure and internal linking plans',
                    'Content briefs and page optimisation',
                    'AI search readiness: content structure, structured data and crawler access',
                    'Site migrations and redesigns without losing rankings',
                    'Monthly reporting from Google Search Console and Analytics',
                ],
                'audience' => [
                    ['label' => 'Businesses with a good website', 'text' => 'that nobody finds.'],
                    ['label' => 'Teams planning a redesign or platform move', 'text' => 'that can’t afford to lose their rankings.'],
                    ['label' => 'SaaS and e-commerce sites', 'text' => 'with technical SEO problems a marketing-only agency can’t fix.'],
                ],
                'sections' => [
                    [
                        'title' => 'Technical SEO, fixed in code',
                        'paragraphs' => [
                            'Most SEO audits end with a spreadsheet for someone else to act on. Because we’re developers, the fixes ship with the audit: robots and indexing rules, canonical tags, redirects, structured data, sitemap generation, image optimisation and Core Web Vitals improvements.',
                            'When we audited this website before relaunching it, the first finding was that every page was blocked from search engines by an environment setting. That kind of problem is invisible in a design review and fatal to rankings, and it’s exactly what we look for first.',
                        ],
                        'points' => [],
                    ],
                    [
                        'title' => 'Content and AI search',
                        'paragraphs' => [
                            'Search is no longer just ten blue links. Google’s AI Overviews and assistants like ChatGPT and Perplexity pull answers from pages that are clear, well structured and trustworthy. We structure content so each section answers a real question directly, back it with structured data, and make sure AI crawlers can access it.',
                        ],
                        'points' => [],
                    ],
                    [
                        'title' => 'What we won’t do',
                        'paragraphs' => [],
                        'points' => [
                            '**Guarantee rankings.** No one controls Google’s results, and anyone who promises a #1 position is guessing.',
                            '**Buy links or use link schemes.** They put your domain at risk of a penalty.',
                            '**Write content for search engines instead of people.**',
                        ],
                    ],
                ],
                'cost_drivers' => [
                    ['label' => 'Site size', 'text' => 'a 20-page site and a 20,000-product store are very different audits.'],
                    ['label' => 'Technical debt', 'text' => 'if indexing, speed or structure are broken, fixing those comes first.'],
                    ['label' => 'Competition', 'text' => 'crowded search results need more content and authority-building to move.'],
                    ['label' => 'Content production', 'text' => 'whether we write the content or brief your team.'],
                    ['label' => 'Platform access', 'text' => 'we can ship fixes fastest when we can work in the codebase directly.'],
                ],
                'process' => [
                    ['title' => 'Audit', 'text' => 'We crawl the site, review Search Console data, and rank issues by impact.'],
                    ['title' => 'Fix', 'text' => 'We ship the technical fixes, starting with anything that blocks indexing.'],
                    ['title' => 'Plan', 'text' => 'We map keywords to pages and build a content calendar.'],
                    ['title' => 'Grow & Report', 'text' => 'We publish, optimise and report monthly on what moved and why.'],
                ],
                'faq' => [
                    ['question' => 'How long does SEO take to show results?', 'answer' => 'Technical fixes, especially ones that unblock indexing, can show results within weeks. Content and authority usually take several months to build. We report progress monthly so you can see the trend.'],
                    ['question' => 'Do you guarantee first-page rankings?', 'answer' => 'No. We commit to the work, the fixes and transparent reporting, not to positions no one can promise.'],
                    ['question' => 'What’s in a monthly report?', 'answer' => 'Clicks, impressions and positions from Google Search Console, organic conversions from Analytics, the work completed, and what’s next.'],
                    ['question' => 'Can you protect our rankings during a redesign?', 'answer' => 'Yes. We map every URL that gets traffic, set up 301 redirects, keep metadata, and monitor Search Console after launch.'],
                    ['question' => 'What is AI search optimisation?', 'answer' => 'It means making your content easy for AI systems to find, understand and cite: clear answers, structured data, and making sure their crawlers aren’t blocked.'],
                ],
                'related' => ['slug' => 'website-development', 'heading' => 'Site holding you back?', 'text' => 'If the problems are structural, a rebuild may be faster than patching.'],
                'cta' => 'Talk to us about SEO',
            ],
        ];
    }
}
