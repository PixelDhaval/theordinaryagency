@extends('layouts.app')

@section('title', 'Web, Software & SEO Services | The Ordinary Agency')
@section('description', 'Website, CMS and e-commerce development, custom CRM, ERP and SaaS, plus developer-led SEO. Explore every service and find the right fit for you.')

@php
    $segments = \App\Support\ServiceCatalog::segments();

    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Web, software & SEO services',
        'url' => route('services'),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $services->values()->map(fn ($service, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('services.show', $service->slug),
                'name' => $service->name,
            ])->all(),
        ],
    ];
@endphp

@push('schema')
    <x-schema :data="$pageSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Services']]"
        eyebrow="Services"
        intro="We design and build across three areas: websites and commerce to get you online and selling, business software to run the company, and growth to get you found. Bring one project, or the whole stack, to a single studio."
    >
        Web, software &amp; <span class="accent">SEO services</span>
    </x-page-header>

    {{-- Which service do you need? --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow number="01" class="text-fg-muted" data-reveal>Find your fit</x-eyebrow>
                <h2 data-split-lines class="mt-10 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">
                    Which service <span class="accent">do you need?</span>
                </h2>
                <p data-reveal class="mt-6 max-w-sm text-fg-muted">
                    Not sure which one fits? <a href="{{ route('contact') }}" class="link-line text-ink">Book a call</a> and we’ll help you figure it out.
                </p>
            </div>
            <ul class="lg:col-span-7 lg:col-start-6">
                @foreach ($services as $service)
                    <li data-reveal class="border-b border-border first:border-t">
                        <a href="{{ route('services.show', $service->slug) }}" class="group grid grid-cols-1 gap-2 py-6 sm:grid-cols-2 sm:items-center">
                            <span class="text-fg-muted">{{ $service->scenario }}</span>
                            <span class="flex items-center justify-between gap-4 text-h3 font-medium tracking-[-0.03em]">
                                {{ $service->name }}
                                <x-phosphor-arrow-right-thin class="size-5 shrink-0 transition-transform duration-500 ease-expo group-hover:translate-x-1" aria-hidden="true" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- The three segments --}}
    @foreach (\App\Support\ServiceCatalog::bySegment() as $segmentKey => $segmentServices)
        <section @class(['px-5 py-28 sm:px-10 sm:py-40', 'bg-ink text-paper' => $loop->even, 'bg-paper text-ink' => $loop->odd]) aria-labelledby="segment-{{ $segmentKey }}">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <x-eyebrow :number="'0'.($loop->iteration + 1)" :class="Arr::toCssClasses(['text-fg-muted-inverse' => $loop->even, 'text-fg-muted' => $loop->odd])" data-reveal>Segment</x-eyebrow>
                    <h2 id="segment-{{ $segmentKey }}" data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">{{ $segments[$segmentKey]['name'] }}</h2>
                </div>
                <p data-reveal @class(['max-w-sm', 'text-fg-muted-inverse' => $loop->even, 'text-fg-muted' => $loop->odd])>{{ $segments[$segmentKey]['description'] }}</p>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($segmentServices as $service)
                    <article @class(['flex flex-col border-t pt-8', 'border-border-inverse' => $loop->parent->even, 'border-border' => $loop->parent->odd])>
                        <h3 class="text-h2 font-medium tracking-[-0.03em]">
                            <a href="{{ route('services.show', $service->slug) }}" class="hover:opacity-70">{{ $service->name }}</a>
                        </h3>
                        <p data-reveal @class(['mt-5', 'text-fg-muted-inverse' => $loop->parent->even, 'text-fg-muted' => $loop->parent->odd])>{{ $service->hub_summary }}</p>
                        <ul data-reveal class="mt-8">
                            @foreach ($service->hub_points as $point)
                                <li @class(['flex items-center gap-3 border-b py-3 text-sm', 'border-border-inverse' => $loop->parent->parent->even, 'border-border' => $loop->parent->parent->odd])>
                                    <x-phosphor-plus-thin :class="Arr::toCssClasses(['size-4 shrink-0', 'text-fg-muted-inverse' => $loop->parent->parent->even, 'text-fg-muted' => $loop->parent->parent->odd])" aria-hidden="true" />
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                        <a data-reveal href="{{ route('services.show', $service->slug) }}" class="link-line mt-8 inline-flex self-start text-sm">
                            Explore {{ Str::lower($service->name) }} <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Products teaser --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted" data-reveal>Our products</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">We build <span class="accent">our own software, too.</span></h2>
            </div>
            <ul class="lg:col-span-6 lg:col-start-7">
                @foreach (\App\Support\ProductCatalog::all() as $product)
                    <li data-reveal class="border-b border-border first:border-t">
                        <a href="{{ route('products.show', $product->slug) }}" class="group grid grid-cols-1 gap-2 py-6 sm:grid-cols-2 sm:items-center">
                            <span class="flex items-center justify-between gap-4 text-h3 font-medium tracking-[-0.03em]">{{ $product->name }}</span>
                            <span class="flex items-center justify-between gap-4 text-fg-muted">
                                {{ $product->category }}
                                <x-phosphor-arrow-right-thin class="size-5 shrink-0 text-ink transition-transform duration-500 ease-expo group-hover:translate-x-1" aria-hidden="true" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta-band text="That’s exactly what we’re built for.">
        Have a project that spans <span class="accent">more than one?</span>
    </x-cta-band>
@endsection
