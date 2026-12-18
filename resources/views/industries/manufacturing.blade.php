@extends('layouts.app')

@section('title', 'Websites for Manufacturers in Gujarat | The Ordinary Agency')
@section('description', 'Custom CMS websites for manufacturers in Ahmedabad and Gujarat: a product catalogue, spec sheets, an enquiry on every product and an admin your team runs.')

{{-- Copy mirrors content/pages/industries/manufacturing.md (E-E-A-T review: seo/campaigns/2026-12-manufacturers-ahmedabad/08-EEAT-REVIEW.md). --}}

@php
    $markdown = fn (string $text): string => Str::inlineMarkdown($text);
    $intro = 'We build custom CMS websites for manufacturers in Ahmedabad and across Gujarat. You get a product catalogue with a page for every product, spec tables and datasheets, an enquiry button that tells you which product the buyer wants, and an admin panel your own team uses to keep it all up to date.';
    $whatsappUrl = 'https://wa.me/'.config('agency.whatsapp').'?text='.rawurlencode('Hi, I’d like a free review of our company website.');

    $features = [
        ['title' => 'Product catalogue', 'text' => 'Categories, filters and search, with one page per product, so a buyer can land directly on the part they searched for.'],
        ['title' => 'Spec tables and datasheets', 'text' => 'Specifications as a readable table on the page, with the PDF datasheet one click away.'],
        ['title' => 'An enquiry on every product', 'text' => 'The form carries the product name with it, so you know what the buyer wants before you call back.'],
        ['title' => 'WhatsApp and click-to-call', 'text' => 'One tap from any page, because buyers often check a supplier on their phone first.'],
        ['title' => 'Certifications and quality', 'text' => 'ISO, CE, GMP or whatever applies to you, shown with the certificate, not just a logo.'],
        ['title' => 'Plant, machinery and capacity', 'text' => 'Real photos and numbers that answer “can they handle my order?”'],
        ['title' => 'Export pages and languages', 'text' => 'Markets you ship to, plus extra languages when your buyers need them.'],
        ['title' => 'Careers', 'text' => 'Openings and a CV upload, so hiring doesn’t run on WhatsApp forwards.'],
    ];

    $lessons = [
        'skrutim' => [
            'fact' => '61 project pages run from one admin panel, with search, filters and a careers form that takes a CV.',
            'lesson' => 'When your track record is the sales pitch, every item deserves its own page with real specifications.',
        ],
        'shyam-granite' => [
            'fact' => '97 pages covering every stone, use, service and town, plus one tap to WhatsApp for today’s rate.',
            'lesson' => 'Buyers don’t search for “granite”. They search for the right stone for a kitchen or a staircase, so we organised the range by colour and use.',
        ],
        'globelink' => [
            'fact' => 'A page for every port service at Kandla and Mundra, and the two ports compared side by side.',
            'lesson' => 'B2B buyers compare options, so put the comparison on the page before they ask for it.',
        ],
    ];

    $steps = [
        ['title' => 'A 20-minute call', 'text' => 'What you make, who buys it, and what your current site is missing.'],
        ['title' => 'A content sheet', 'text' => 'One simple sheet for products, specs, photos and certificates.'],
        ['title' => 'Design', 'text' => 'A custom design around your products, not a template.'],
        ['title' => 'Build', 'text' => 'The catalogue and admin panel, set up with your content.'],
        ['title' => 'Training and handover', 'text' => 'A live walkthrough for your team and a short written guide.'],
    ];

    $costDrivers = [
        ['label' => 'Products and categories', 'text' => 'Each category gets its own filters and spec fields.'],
        ['label' => 'Languages', 'text' => 'Each extra language adds templates, content and SEO set-up.'],
        ['label' => 'Content readiness', 'text' => 'Product photos, specs and datasheets that already exist make the build faster.'],
        ['label' => 'Extras', 'text' => 'Dealer logins, ERP connections or a quote builder are scoped separately.'],
    ];

    $faq = [
        ['question' => 'How much does a website for a manufacturing company cost?', 'answer' => 'It depends mainly on how many products and categories you have, how many languages you need, and how ready your content is. We quote a fixed price after a 20-minute call.'],
        ['question' => 'We already get enquiries from IndiaMART. Do we need a website?', 'answer' => 'Keep IndiaMART: it’s where many buyers find suppliers. But a listing looks like every other listing. Serious buyers, especially export buyers and OEMs, look you up before they call, and your website is what they find. It should show your full range, specs, certifications and capacity, which a marketplace listing can’t.'],
        ['question' => 'Who updates the products?', 'answer' => 'Your team. Products, categories, specs, datasheets and certificates are all editable in the admin panel. We train whoever will use it, with a live walkthrough and a short written guide.'],
        ['question' => 'Can the site be in more than one language?', 'answer' => 'Yes. English usually comes first for export buyers, and Hindi, Gujarati or a buyer-market language can be added. Each extra language adds templates, content and SEO set-up, so we scope it separately.'],
        ['question' => 'How long does it take?', 'answer' => 'The build takes days, not months. The pace is usually set by content: product photos, specs and certificates. We send a content sheet on the first day and give you a launch date once it’s filled in.'],
        ['question' => 'Do you host and maintain it?', 'answer' => 'Yes. We can set up hosting in your name and offer ongoing maintenance, or hand everything to your own team.'],
        ['question' => 'Will buyers find it on Google?', 'answer' => 'Every page has editable titles, descriptions and an automatic XML sitemap. For ongoing work such as Google Business Profile, product-page optimisation and monthly reporting, see our [SEO service](/services/seo).'],
    ];

    $areaServed = collect(config('agency.local_areas'))
        ->map(fn (string $city): array => ['@type' => 'City', 'name' => $city])
        ->push(['@type' => 'State', 'name' => 'Gujarat'])
        ->all();

    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Websites for manufacturers',
        'serviceType' => 'Website development for manufacturers',
        'description' => $intro,
        'url' => route('industries.manufacturing'),
        'provider' => ['@id' => url('/').'#organization'],
        'audience' => ['@type' => 'BusinessAudience', 'audienceType' => 'Manufacturers'],
        'areaServed' => $areaServed,
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'What a manufacturer’s website includes',
            'itemListElement' => collect($features)->map(fn (array $feature) => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $feature['title']],
            ])->all(),
        ],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faq)->map(fn (array $item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($markdown($item['answer']))],
        ])->all(),
    ];
@endphp

@push('schema')
    <x-schema :data="$serviceSchema" />
    <x-schema :data="$faqSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Services', 'url' => route('services')], ['label' => 'Manufacturers']]"
        eyebrow="Industries · Manufacturing"
        :intro="$intro"
    >
        Websites for <span class="accent">manufacturers</span>
    </x-page-header>

    <section class="bg-paper px-5 text-ink sm:px-10">
        <x-system-diagram word="Catalogue" :nodes="['Category', 'Product', 'Specs', 'Datasheet', 'Enquiry']" label="Industries / Manufacturing" />
    </section>

    {{-- What a manufacturer's website needs --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="01" class="text-fg-muted" data-reveal>Scope</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">What a manufacturer’s <span class="accent">website needs</span></h2>
            </div>
            <p data-reveal class="max-w-xl text-h3 leading-[1.45] tracking-[-0.01em] text-fg-muted lg:col-span-6 lg:col-start-7">
                A manufacturer’s website is a product catalogue first and a brochure second. Buyers use it to check that you make the exact thing they need, to the spec they need, before they pick up the phone.
            </p>
        </div>
        <ol class="mt-16 grid grid-cols-1 gap-x-10 border-t border-border sm:grid-cols-2">
            @foreach ($features as $feature)
                <li data-reveal class="flex gap-6 border-b border-border py-8">
                    <span class="text-eyebrow tabular-nums text-fg-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span>
                        <span class="block text-h3 font-medium tracking-[-0.02em]">{{ $feature['title'] }}</span>
                        <span class="mt-2 block max-w-md text-fg-muted">{{ $feature['text'] }}</span>
                    </span>
                </li>
            @endforeach
        </ol>
        <p data-reveal class="mt-8 text-sm text-fg-muted">Each one is editable from your admin panel.</p>
    </section>

    {{-- A CMS your team runs --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="02" class="text-fg-muted-inverse" data-reveal>Your admin</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">A CMS your <span class="accent">team runs</span></h2>
            </div>
            <div class="space-y-6 text-fg-muted-inverse lg:col-span-6 lg:col-start-7 [&_a]:text-paper [&_a]:underline [&_a]:decoration-1 [&_a]:underline-offset-4">
                <p data-reveal class="text-h3 leading-[1.45] tracking-[-0.01em] text-paper">
                    Your catalogue changes all the time: a new product, a revised spec, a renewed certificate. On most factory websites every change means calling whoever built it.
                </p>
                <p data-reveal class="max-w-xl leading-relaxed">{!! $markdown('As part of our [CMS website development](/services/cms-website-development) work, we build the admin panel with Laravel and Filament, the same setup that runs this website’s case studies and journal. Your team adds a product, attaches its datasheet and publishes it, without touching code.') !!}</p>
                <dl data-reveal class="grid grid-cols-2 gap-6 border-t border-border-inverse pt-8">
                    <div>
                        <dt class="font-display text-[clamp(3rem,6vw,5rem)] font-light leading-none text-paper">61</dt>
                        <dd class="mt-3 text-sm">project pages for Skrutim Infra in Ahmedabad, each with quick facts and specifications</dd>
                    </div>
                    <div>
                        <dt class="font-display text-[clamp(3rem,6vw,5rem)] font-light leading-none text-paper">1</dt>
                        <dd class="mt-3 text-sm">admin panel running all of them, searchable and filterable</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Proof: only published case studies --}}
    @if ($projects->isNotEmpty())
        <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <x-eyebrow number="03" class="text-fg-muted" data-reveal>Proof</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Work for B2B businesses <span class="accent">in Gujarat</span></h2>
                </div>
                <p data-reveal class="max-w-xl text-fg-muted lg:col-span-5 lg:col-start-8 lg:self-end">
                    None of these clients is a factory, but each had a manufacturer’s problem: a large range, technical detail, and buyers who check a website before they pick up the phone.
                </p>
            </div>
            <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <div>
                        <x-work-card :project="$project" aspect="aspect-[4/3]" />
                        @isset($lessons[$project->slug])
                            <div data-reveal class="mt-6 space-y-3 border-t border-border pt-5 text-sm leading-relaxed">
                                <p>{{ $lessons[$project->slug]['fact'] }}</p>
                                <p class="text-fg-muted"><span class="text-ink">What we learned:</span> {{ $lessons[$project->slug]['lesson'] }}</p>
                            </div>
                        @endisset
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- How it works --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <x-eyebrow number="04" class="text-fg-muted-inverse" data-reveal>Process</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">How it <span class="accent">works</span></h2>
            </div>
            <a href="{{ route('process') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                How every project runs <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
            </a>
        </div>
        <ol class="mt-16 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($steps as $step)
                <li data-reveal class="border-t border-border-inverse py-8">
                    <span class="font-display text-[clamp(3rem,5vw,4.5rem)] font-light leading-none text-paper/80">0{{ $loop->iteration }}</span>
                    <h3 class="mt-8 text-h3 font-medium tracking-[-0.03em]">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-fg-muted-inverse">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
        <p data-reveal class="mt-8 max-w-2xl text-fg-muted-inverse">
            The build itself takes days, not months. What usually sets the pace is getting product content together, so we start on that from the first call.
        </p>
    </section>

    {{-- What affects cost --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow number="05" class="text-fg-muted" data-reveal>Pricing</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">What affects <span class="accent">cost</span></h2>
                <p data-reveal class="mt-6 max-w-sm text-fg-muted">We quote a fixed price after the first call, based on:</p>
            </div>
            <dl class="lg:col-span-7 lg:col-start-6">
                @foreach ($costDrivers as $driver)
                    <div data-reveal class="grid grid-cols-1 gap-2 border-t border-border py-6 sm:grid-cols-3">
                        <dt class="font-medium">{{ $driver['label'] }}</dt>
                        <dd class="text-fg-muted sm:col-span-2">{{ $driver['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Areas we serve --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow number="06" class="text-fg-muted" data-reveal>Where</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">Areas we <span class="accent">serve</span></h2>
            </div>
            <div class="space-y-6 lg:col-span-7 lg:col-start-6">
                <p data-reveal class="max-w-2xl leading-relaxed text-fg-muted">
                    Most of our manufacturing conversations happen on the shop floor. We visit units across Ahmedabad’s industrial estates, including Vatva, Naroda, Odhav, Narol, Kathwada, Changodar, Sanand and Bavla, and further out in Santej, Kalol, Chhatral, Gandhinagar and Mehsana. Seeing the machines and the products is the fastest way to plan a catalogue. Outside Gujarat, we work remotely.
                </p>
                <a data-reveal href="{{ route('locations.ahmedabad') }}" class="link-line inline-flex text-sm">
                    Website development in Ahmedabad <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
            </div>
        </div>
    </section>

    @include('partials.founder')

    {{-- FAQ --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow class="text-fg-muted" data-reveal>FAQ</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Questions, <span class="accent">answered</span></h2>
            </div>
            <div class="lg:col-span-7 lg:col-start-6">
                @foreach ($faq as $item)
                    <details data-reveal class="faq group border-b border-border first:border-t">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 py-6 text-h3 font-medium tracking-[-0.02em]">
                            {{ $item['question'] }}
                            <x-phosphor-plus-thin class="faq-icon size-6 shrink-0" aria-hidden="true" />
                        </summary>
                        <p class="max-w-2xl pb-8 text-fg-muted [&_a]:text-ink [&_a]:underline [&_a]:decoration-1 [&_a]:underline-offset-4">{!! $markdown($item['answer']) !!}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band
        eyebrow="Free website review"
        text="We’ll record a short video of what a buyer sees on your site today, and the three things we’d fix first."
        label="Request a free review"
        :href="route('contact', ['service' => 'CMS Website Development'])"
        secondary-label="WhatsApp us"
        :secondary-href="$whatsappUrl"
    >
        Get a free review of your <span class="accent">current website</span>
    </x-cta-band>
@endsection
