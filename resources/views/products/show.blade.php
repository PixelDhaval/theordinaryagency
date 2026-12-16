@extends('layouts.app')

@section('title', $product->meta_title)
@section('description', $product->meta_description)

@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $product->name,
        'applicationCategory' => $product->application_category,
        'operatingSystem' => 'Web',
        'description' => $product->meta_description,
        'url' => route('products.show', $product->slug),
        'creator' => ['@id' => url('/').'#organization'],
        'publisher' => ['@id' => url('/').'#organization'],
    ];
@endphp

@push('schema')
    <x-schema :data="$productSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Products', 'url' => route('products')], ['label' => $product->name]]"
        :eyebrow="$product->category"
        :intro="$product->intro"
    >
        {{ $product->name }}
    </x-page-header>

    <section class="bg-paper px-5 text-ink sm:px-10">
        <x-system-diagram :word="$product->graphic['word']" :nodes="$product->graphic['nodes']" label="Product / {{ $product->category }}" />
    </section>

    @foreach ($product->sections as $section)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-eyebrow :number="'0'.$loop->iteration" class="text-fg-muted" data-reveal>{{ $product->name }}</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">{{ $section['title'] }}</h2>
                </div>
                <div class="space-y-6 lg:col-span-7 lg:col-start-6">
                    @foreach ($section['paragraphs'] as $paragraph)
                        <p data-reveal class="max-w-2xl text-h3 leading-[1.45] tracking-[-0.01em] first:text-ink [&:not(:first-child)]:text-base [&:not(:first-child)]:text-fg-muted">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- Features, pricing and status stay out until the owner confirms them (content/pages/products/*.md). --}}

    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow class="text-fg-muted" data-reveal>Audience</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Who it’s for</h2>
            </div>
            <p data-reveal class="max-w-2xl text-h3 leading-[1.45] tracking-[-0.01em] lg:col-span-7 lg:col-start-6">{{ $product->audience }}</p>
        </div>
    </section>

    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted-inverse" data-reveal>Get in touch</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">{{ $product->cta }}</h2>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <p data-reveal class="max-w-lg text-fg-muted-inverse">{{ $product->enquiry }}</p>
                <div data-reveal class="mt-10">
                    <x-button :href="route('contact', ['service' => $product->name])">{{ $product->cta }}</x-button>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted" data-reveal>Built by The Ordinary Agency</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">The team behind {{ $product->name }} <span class="accent">builds for clients, too.</span></h2>
            </div>
            <nav class="lg:col-span-6 lg:col-start-7" aria-label="Related services and products">
                <x-eyebrow class="text-fg-muted" data-reveal>Related</x-eyebrow>
                <ul class="mt-8 border-t border-border">
                    @foreach ($relatedServices as $service)
                        <li class="border-b border-border">
                            <a href="{{ route('services.show', $service->slug) }}" class="group flex items-center justify-between py-4">
                                <span class="transition-transform duration-500 ease-expo group-hover:translate-x-2">{{ $service->name }}</span>
                                <x-phosphor-arrow-right-thin class="size-4" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                    @foreach ($otherProducts as $other)
                        <li class="border-b border-border">
                            <a href="{{ route('products.show', $other->slug) }}" class="group flex items-center justify-between py-4">
                                <span class="transition-transform duration-500 ease-expo group-hover:translate-x-2">{{ $other->name }} <span class="text-fg-muted">- {{ $other->category }}</span></span>
                                <x-phosphor-arrow-right-thin class="size-4" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </section>
@endsection
