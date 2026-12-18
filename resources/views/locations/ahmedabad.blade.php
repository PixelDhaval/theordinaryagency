@extends('layouts.app')

@section('title', 'Website Development Company Ahmedabad | The Ordinary Agency')
@section('description', 'Ahmedabad studio building custom websites, CMS sites, online stores, CRMs and ERPs. We meet you at your office, showroom or unit, in and around the city.')

{{-- Copy mirrors content/pages/locations/ahmedabad.md (E-E-A-T review: seo/campaigns/2026-12-manufacturers-ahmedabad/08-EEAT-REVIEW.md). --}}

@php
    $markdown = fn (string $text): string => Str::inlineMarkdown($text);
    $services = \App\Support\ServiceCatalog::all();
    $intro = 'The Ordinary Agency is a website development company in Ahmedabad. One studio designs and builds custom websites, CMS websites, online stores and business software for companies across the city and its industrial estates. And we meet you where you work: your office, showroom or factory floor.';
    $whatsappUrl = 'https://wa.me/'.config('agency.whatsapp').'?text='.rawurlencode('Hi, I’d like to talk about a website for our business.');

    $reasons = [
        ['label' => 'We come to you.', 'text' => 'A meeting at your office or unit is the fastest way for us to understand your business, and it saves you a trip across the city.'],
        ['label' => 'One team designs and builds.', 'text' => 'The people who design your website are the people who build it, so nothing gets lost between a design agency and a developer.'],
        ['label' => 'You run it afterwards.', 'text' => 'Every site comes with an admin panel and training, so changes don’t wait on us.'],
    ];

    $steps = [
        ['title' => 'Call or meeting', 'text' => '20 minutes on what you need and what you have now.'],
        ['title' => 'Fixed quote', 'text' => 'A clear scope and price, with no hourly billing surprises.'],
        ['title' => 'Design and build', 'text' => 'One team, with you reviewing as we go.'],
        ['title' => 'Launch and training', 'text' => 'Your team gets the admin panel and a walkthrough.'],
    ];

    $faq = [
        ['question' => 'Do you have an office in Ahmedabad?', 'answer' => 'We’re based in Ahmedabad, but we don’t run a walk-in office. We meet clients at their office, showroom or unit, which most business owners prefer, and work remotely between meetings.'],
        ['question' => 'Do you only work with Ahmedabad businesses?', 'answer' => 'No. We meet in person across Ahmedabad, Gandhinagar and nearby estates, and work remotely with clients elsewhere in India and abroad.'],
        ['question' => 'How much does a website cost in Ahmedabad?', 'answer' => 'It depends on what the site has to do: a few pages, a product catalogue, an online store or a custom system. We give you a fixed price after a short call, so you know the full cost before anything starts.'],
        ['question' => 'How quickly can you start?', 'answer' => 'Usually within days of agreeing the scope. Most of the timeline depends on how quickly content (text, photos, product details) is ready, and we help you gather it.'],
        ['question' => 'Can you help my business show up on Google in Ahmedabad?', 'answer' => 'Yes. Our [SEO service](/services/seo) covers Google Business Profile, local search and on-page work. Every site we build also ships with editable titles, descriptions and an XML sitemap.'],
        ['question' => 'Can I see websites you’ve built?', 'answer' => 'Yes. See [our work](/work), including the [Skrutim case study](/work/skrutim) from Ahmedabad.'],
    ];

    $areaServed = collect(config('agency.local_areas'))
        ->map(fn (string $city): array => ['@type' => 'City', 'name' => $city])
        ->push(['@type' => 'State', 'name' => 'Gujarat'])
        ->all();

    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Website development in Ahmedabad',
        'serviceType' => 'Website development',
        'description' => $intro,
        'url' => route('locations.ahmedabad'),
        'provider' => ['@id' => url('/').'#organization'],
        'areaServed' => $areaServed,
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Services in Ahmedabad',
            'itemListElement' => $services->map(fn ($service) => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $service->name, 'url' => route('services.show', $service->slug)],
            ])->values()->all(),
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
    <x-page-header :breadcrumbs="[['label' => 'Ahmedabad']]" eyebrow="Ahmedabad, Gujarat" :intro="$intro">
        Website development company in <span class="accent">Ahmedabad</span>
    </x-page-header>

    <section class="bg-paper px-5 text-ink sm:px-10">
        <x-system-diagram word="Ahmedabad" :nodes="['Meet', 'Scope', 'Design', 'Build', 'Launch']" label="Locations / Gujarat" />
    </section>

    {{-- Why a studio in Ahmedabad --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="01" class="text-fg-muted" data-reveal>Local</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Why a studio <span class="accent">in Ahmedabad</span></h2>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <p data-reveal class="max-w-xl text-h3 leading-[1.45] tracking-[-0.01em] text-fg-muted">
                    A lot of business in Ahmedabad still starts with a conversation. It might be a referral, a trade fair, a dealer meeting or a marketplace enquiry. Your website rarely makes the first introduction. It’s where people check you out afterwards.
                </p>
                <p data-reveal class="mt-6 max-w-xl text-fg-muted">
                    So we build sites that back up that conversation. They’re clear about what you make or sell, quick on a phone, and easy to act on with a call or a WhatsApp message.
                </p>
                <ul class="mt-10 border-t border-border">
                    @foreach ($reasons as $reason)
                        <li data-reveal class="border-b border-border py-5">
                            <span class="font-medium">{{ $reason['label'] }}</span>
                            <span class="text-fg-muted">{{ $reason['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow number="02" class="text-fg-muted" data-reveal>Services</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">What we build for <span class="accent">Ahmedabad businesses</span></h2>
                <p data-reveal class="mt-6 max-w-sm text-fg-muted">All seven services, delivered by the same team.</p>
            </div>
            <nav class="lg:col-span-7 lg:col-start-6" aria-label="Services">
                <ul class="border-t border-border">
                    @foreach ($services as $service)
                        <li class="border-b border-border">
                            <a href="{{ route('services.show', $service->slug) }}" class="group grid grid-cols-1 gap-1 py-5 sm:grid-cols-12 sm:items-center sm:gap-4">
                                <span class="font-medium transition-transform duration-500 ease-expo group-hover:translate-x-2 sm:col-span-5">{{ $service->name }}</span>
                                <span class="text-sm text-fg-muted sm:col-span-6">{{ $service->summary }}</span>
                                <x-phosphor-arrow-right-thin class="hidden size-4 justify-self-end sm:col-span-1 sm:block" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </section>

    {{-- Industries --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="03" class="text-fg-muted-inverse" data-reveal>Industries</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Built for <span class="accent">manufacturers</span></h2>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <p data-reveal class="text-h3 leading-[1.45] tracking-[-0.01em] text-paper">
                    Ahmedabad’s estates are full of manufacturers whose websites don’t match the quality of what they make. We build catalogue websites with spec sheets and an enquiry on every product.
                </p>
                <a data-reveal href="{{ route('industries.manufacturing') }}" class="link-line mt-8 inline-flex text-sm">
                    Websites for manufacturers <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
                <p data-reveal class="mt-10 max-w-xl border-t border-border-inverse pt-8 text-fg-muted-inverse">
                    We’ve also built for construction (Skrutim, Ahmedabad), stone and building materials (Shyam Granite, Kutch), port logistics (Globelink, Kandla and Mundra), fashion e-commerce (Noor Te Nakhra) and film production (Nikkzyan).
                </p>
            </div>
        </div>
    </section>

    {{-- Work (only published case studies) --}}
    @if ($projects->isNotEmpty())
        <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
            <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                <div>
                    <x-eyebrow number="04" class="text-fg-muted" data-reveal>Work</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Work from Ahmedabad <span class="accent">and Gujarat</span></h2>
                </div>
                <a href="{{ route('work') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                    See all work <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
            </div>
            <p data-reveal class="mt-10 max-w-2xl text-fg-muted">
                Skrutim Infra builds high-rise residential and commercial projects in Ahmedabad. Their website puts the company film up front and gives each of their 61 projects its own page, with quick facts, specifications, search and filters, all run from an admin panel.
            </p>
            <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-work-card :project="$project" aspect="aspect-[4/3]" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- We come to you --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted-inverse" data-reveal>Meetings</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">We come <span class="accent">to you</span></h2>
            </div>
            <div class="space-y-6 text-fg-muted-inverse lg:col-span-6 lg:col-start-7">
                <p data-reveal class="text-h3 leading-[1.45] tracking-[-0.01em] text-paper">
                    We don’t keep a walk-in office. Instead we meet you at your place, anywhere in Ahmedabad, Gandhinagar and the nearby estates, and keep in touch by phone, email and WhatsApp in between.
                </p>
                <p data-reveal class="max-w-xl">
                    We cover anywhere in Ahmedabad and Gandhinagar in person, plus the industrial estates at Vatva, Naroda, Odhav, Changodar and Sanand, and out to Kalol and Mehsana. Everywhere else in India and abroad, we work remotely.
                </p>
            </div>
        </div>
    </section>

    {{-- How a project runs --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <x-eyebrow number="05" class="text-fg-muted" data-reveal>Process</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">How a project <span class="accent">runs</span></h2>
            </div>
            <a href="{{ route('process') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                How every project runs <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
            </a>
        </div>
        <ol class="mt-16 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <li data-reveal class="border-t border-border py-8">
                    <span class="font-display text-[clamp(3rem,5vw,4.5rem)] font-light leading-none text-ink/80">0{{ $loop->iteration }}</span>
                    <h3 class="mt-8 text-h3 font-medium tracking-[-0.03em]">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-fg-muted">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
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
        text="Tell us about your business, and we’ll come to you."
        label="Book a call"
        :href="route('contact')"
        secondary-label="WhatsApp us"
        :secondary-href="$whatsappUrl"
    >
        Let’s <span class="accent">meet</span>
    </x-cta-band>
@endsection
