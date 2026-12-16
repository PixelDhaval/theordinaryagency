@extends('layouts.app')

@section('title', 'Our Products: FinZero & The Vow Theory | The Ordinary Agency')
@section('description', 'Software we design and build ourselves: FinZero for accounting and invoicing, and The Vow Theory for digital wedding invitations and websites.')

@php
    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Products by The Ordinary Agency',
        'url' => route('products'),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $products->values()->map(fn ($product, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('products.show', $product->slug),
                'name' => $product->name,
            ])->all(),
        ],
    ];
@endphp

@push('schema')
    <x-schema :data="$pageSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Products']]"
        eyebrow="Products"
        intro="Alongside client work, we design and build our own software. It’s how we keep our product thinking sharp, and the best proof we can offer that we know what it takes to ship and support a real SaaS product."
    >
        Products <span class="accent">we build</span>
    </x-page-header>

    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="space-y-24 sm:space-y-32">
            @foreach ($products as $product)
                <article class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
                    <a href="{{ route('products.show', $product->slug) }}" data-cursor="View" @class(['group block lg:col-span-7', 'lg:order-last lg:col-start-6' => $loop->even])>
                        @if ($product->thumbnail)
                            <figure data-clip-reveal class="flex aspect-[4/5] flex-col justify-between gap-6 overflow-hidden bg-ink p-6 sm:aspect-[16/10] sm:p-10">
                                <div class="flex items-center justify-between gap-4">
                                    <img src="{{ asset($product->logo) }}" alt="{{ $product->name }}" width="164" height="40" loading="lazy" class="block h-7 w-auto sm:h-9">
                                    <span class="text-eyebrow uppercase tracking-[0.25em] text-fg-muted-inverse">{{ $product->category }}</span>
                                </div>
                                <img src="{{ asset($product->thumbnail) }}" alt="The {{ $product->name }} dashboard" width="2880" height="1800" loading="lazy" decoding="async" class="block min-h-0 w-full flex-1 border border-border-inverse object-cover object-left-top transition-transform duration-700 ease-expo group-hover:scale-[1.02]">
                            </figure>
                        @else
                            <x-system-diagram :word="$product->graphic['word']" :nodes="$product->graphic['nodes']" label="Product" class="sm:!aspect-[16/10] lg:!aspect-[16/10]" />
                        @endif
                    </a>
                    <div @class(['lg:col-span-4', 'lg:col-start-9' => $loop->odd])>
                        <span data-reveal class="block font-display text-[clamp(3rem,6vw,5rem)] font-light leading-none text-fg-muted">0{{ $loop->iteration }}</span>
                        <h2 data-split-lines class="mt-6 text-h1 font-medium leading-[1] tracking-[-0.035em]">{{ $product->name }}</h2>
                        <p data-reveal class="mt-4 text-eyebrow uppercase tracking-[0.25em] text-fg-muted">{{ $product->category }}</p>
                        <p data-reveal class="mt-6 text-fg-muted">{{ $product->summary }}</p>
                        <a data-reveal href="{{ route('products.show', $product->slug) }}" class="link-line mt-8 inline-flex text-sm">
                            Explore {{ $product->name }} <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="flex flex-col gap-10 border-t border-border pt-16 md:flex-row md:items-end md:justify-between">
            <div>
                <x-eyebrow class="text-fg-muted" data-reveal>For founders</x-eyebrow>
                <p data-reveal class="mt-8 max-w-xl text-h2 font-medium leading-[1.1] tracking-[-0.03em]">
                    Want a product like this built for you?
                </p>
            </div>
            <div data-reveal>
                <x-button :href="route('services.show', 'saas-development')" variant="outline-dark">See SaaS development</x-button>
            </div>
        </div>
    </section>

    <x-cta-band>Let’s <span class="accent">talk.</span></x-cta-band>
@endsection
