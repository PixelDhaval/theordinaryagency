@extends('layouts.app')

@section('title', $service->meta_title)
@section('description', $service->meta_description)

@php
    $segment = \App\Support\ServiceCatalog::segments()[$service->segment];
    $segmentNumber = array_search($service->segment, array_keys(\App\Support\ServiceCatalog::segments()), true) + 1;
    $markdown = fn (string $text): string => Str::inlineMarkdown($text);
    $figureNumber = str_pad((string) (\App\Support\ServiceCatalog::all()->search(fn ($item) => $item->slug === $service->slug) + 1), 2, '0', STR_PAD_LEFT);

    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service->heading.' '.$service->accent,
        'serviceType' => $service->name,
        'category' => $segment['name'],
        'description' => $service->meta_description,
        'url' => route('services.show', $service->slug),
        'provider' => ['@id' => url('/').'#organization'],
        'areaServed' => config('agency.area_served'),
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'What’s included',
            'itemListElement' => collect($service->included)->map(fn (string $item) => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $item],
            ])->all(),
        ],
    ];

    $faqSchema = $service->faq ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($service->faq)->map(fn (array $item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($markdown($item['answer']))],
        ])->all(),
    ] : null;

    $sectionNumber = 2;
@endphp

@push('schema')
    <x-schema :data="$serviceSchema" />
    @if ($faqSchema)
        <x-schema :data="$faqSchema" />
    @endif
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Services', 'url' => route('services')], ['label' => $service->name]]"
        :eyebrow="$segment['name']"
        :intro="$service->intro"
    >
        {{ $service->heading }} <span class="accent">{{ $service->accent }}</span>
    </x-page-header>

    <section class="bg-paper px-5 text-ink sm:px-10">
        <x-system-diagram :word="$service->graphic['word']" :nodes="$service->graphic['nodes']" :label="'0'.$segmentNumber.' / '.$segment['name']" :figure="$figureNumber" />
    </section>

    {{-- What's included / Who this is for --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-20 lg:grid-cols-2 lg:gap-16">
            <div>
                <x-eyebrow number="01" class="text-fg-muted" data-reveal>Scope</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">What’s included</h2>
                <ul class="mt-10 border-t border-border">
                    @foreach ($service->included as $item)
                        <li data-reveal class="flex items-start gap-4 border-b border-border py-5">
                            <x-phosphor-plus-thin class="mt-1 size-4 shrink-0 text-fg-muted" aria-hidden="true" />
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div>
                <x-eyebrow number="02" class="text-fg-muted" data-reveal>Audience</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Who this is for</h2>
                <ul class="mt-10 border-t border-border">
                    @foreach ($service->audience as $item)
                        <li data-reveal class="border-b border-border py-5">
                            <span class="font-medium">{{ $item['label'] }}</span>
                            <span class="text-fg-muted">{{ $item['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    @if ($service->explainer)
        <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
            <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-eyebrow :number="'0'.(++$sectionNumber)" class="text-fg-muted" data-reveal>Choosing</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">{{ $service->explainer['title'] }}</h2>
                </div>
                <div class="lg:col-span-7 lg:col-start-6">
                    <dl>
                        @foreach ($service->explainer['items'] as $item)
                            <div data-reveal class="grid grid-cols-1 gap-2 border-t border-border py-6 sm:grid-cols-3">
                                <dt class="font-display text-h3 font-light">{{ $item['label'] }}</dt>
                                <dd class="text-fg-muted sm:col-span-2 [&_a]:text-ink [&_a]:underline [&_a]:decoration-1 [&_a]:underline-offset-4">{!! $markdown($item['text']) !!}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if ($service->explainer['note'])
                        <p data-reveal class="border-t border-border pt-6 text-sm text-fg-muted">{{ $service->explainer['note'] }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @foreach ($service->sections as $section)
        <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
            <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-eyebrow :number="'0'.(++$sectionNumber)" class="text-fg-muted" data-reveal>{{ $service->name }}</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">{{ $section['title'] }}</h2>
                </div>
                <div class="space-y-6 lg:col-span-7 lg:col-start-6 [&_a]:underline [&_a]:decoration-1 [&_a]:underline-offset-4">
                    @foreach ($section['paragraphs'] as $paragraph)
                        <p data-reveal class="max-w-2xl leading-relaxed text-fg-muted [&_strong]:font-medium [&_strong]:text-ink">{!! $markdown($paragraph) !!}</p>
                    @endforeach
                    @if ($section['points'])
                        <ul class="border-t border-border">
                            @foreach ($section['points'] as $point)
                                <li data-reveal class="flex items-start gap-4 border-b border-border py-5 [&_strong]:font-medium">
                                    <x-phosphor-plus-thin class="mt-1 size-4 shrink-0 text-fg-muted" aria-hidden="true" />
                                    <span>{!! $markdown($point) !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>
    @endforeach

    {{-- Process --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <x-eyebrow :number="'0'.(++$sectionNumber)" class="text-fg-muted-inverse" data-reveal>Process</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Our <span class="accent">process</span></h2>
            </div>
            <a href="{{ route('process') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                How every project runs <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
            </a>
        </div>
        <ol class="mt-16 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($service->process as $step)
                <li data-reveal class="border-t border-border-inverse py-8">
                    <span class="font-display text-[clamp(3rem,5vw,4.5rem)] font-light leading-none text-paper/80">0{{ $loop->iteration }}</span>
                    <h3 class="mt-8 text-h3 font-medium tracking-[-0.03em]">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-fg-muted-inverse">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Cost & timeline drivers --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow :number="'0'.(++$sectionNumber)" class="text-fg-muted" data-reveal>Pricing</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">What affects <span class="accent">cost and timeline</span></h2>
                <p data-reveal class="mt-6 max-w-sm text-fg-muted">We quote a fixed price after a discovery call, based on:</p>
            </div>
            <dl class="lg:col-span-7 lg:col-start-6">
                @foreach ($service->cost_drivers as $driver)
                    <div data-reveal class="grid grid-cols-1 gap-2 border-t border-border py-6 sm:grid-cols-3">
                        <dt class="font-medium">{{ $driver['label'] }}</dt>
                        <dd class="text-fg-muted sm:col-span-2">{{ Str::ucfirst($driver['text']) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Case studies (only when published work in this discipline exists) --}}
    @if ($projects->isNotEmpty())
        <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
            <div class="flex flex-col gap-8 border-t border-border pt-16 md:flex-row md:items-end md:justify-between">
                <div>
                    <x-eyebrow class="text-fg-muted" data-reveal>Case studies</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Related <span class="accent">work</span></h2>
                </div>
                <a href="{{ route('work') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                    See all work <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
            </div>
            <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2">
                @foreach ($projects as $project)
                    <x-work-card :project="$project" aspect="aspect-[4/3]" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    @if ($service->faq)
        <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
            <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-eyebrow class="text-fg-muted" data-reveal>FAQ</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Questions, <span class="accent">answered</span></h2>
                </div>
                <div class="lg:col-span-7 lg:col-start-6">
                    @foreach ($service->faq as $item)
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
    @endif

    {{-- Related service + other services --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-16 border-t border-border pt-16 lg:grid-cols-12">
            @if ($related)
                <div class="lg:col-span-5">
                    <x-eyebrow class="text-fg-muted" data-reveal>Pairs well with</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">{{ $service->related['heading'] }}</h2>
                    <p data-reveal class="mt-4 max-w-md text-fg-muted">{{ $service->related['text'] }}</p>
                    <a data-reveal href="{{ route('services.show', $related->slug) }}" class="link-line mt-6 inline-flex text-sm">
                        {{ $related->name }} <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                    </a>
                </div>
            @endif
            <nav class="lg:col-span-6 lg:col-start-7" aria-label="Other services">
                <x-eyebrow class="text-fg-muted" data-reveal>Other services</x-eyebrow>
                <ul class="mt-8 border-t border-border">
                    @foreach ($otherServices as $other)
                        <li class="border-b border-border">
                            <a href="{{ route('services.show', $other->slug) }}" class="group flex items-center justify-between gap-4 py-4">
                                <span class="transition-transform duration-500 ease-expo group-hover:translate-x-2">{{ $other->name }}</span>
                                <span class="flex items-center gap-4 text-sm text-fg-muted">
                                    <span class="hidden sm:inline">{{ \App\Support\ServiceCatalog::segments()[$other->segment]['name'] }}</span>
                                    <x-phosphor-arrow-right-thin class="size-4 text-ink" aria-hidden="true" />
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </section>

    <x-cta-band :label="$service->cta" :href="route('contact', ['service' => $service->name])">
        Ready to <span class="accent">start?</span>
    </x-cta-band>
@endsection
