@extends('layouts.app')

@php
    $canonical = $project->seoCanonical(route('work.show', $project->slug));
    $results = $project->results;

    $facts = array_filter([
        'Client' => $project->client,
        'Industry' => $project->industry,
        'Services' => implode(', ', $project->services ?: [$project->discipline]),
        'Year' => $project->year,
        'Timeline' => $project->duration,
        'Location' => $project->location,
    ]);

    $narrative = array_filter([
        'The challenge' => $project->challenge,
        'Our approach' => $project->approach,
        'The outcome' => $project->outcome,
    ]);

    $pageSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $project->title,
        'headline' => $project->title,
        'description' => $project->seoDescription($project->summary),
        'url' => $canonical,
        'image' => $project->seoImageUrl(),
        'dateCreated' => $project->year ? (string) $project->year : null,
        'dateModified' => $project->updated_at?->toIso8601String(),
        'genre' => $project->discipline,
        'about' => $project->industry,
        'keywords' => $project->tech_stack ? implode(', ', $project->tech_stack) : null,
        'creator' => ['@id' => url('/').'#organization'],
        'sourceOrganization' => ['@type' => 'Organization', 'name' => $project->client, 'url' => $project->website_url],
        'review' => $project->hasTestimonial() ? [
            '@type' => 'Review',
            'reviewBody' => $project->testimonial_quote,
            'author' => ['@type' => 'Person', 'name' => $project->testimonial_author],
        ] : null,
    ]);
@endphp

@section('title', $project->seoTitle($project->title.' - '.$project->discipline.' for '.$project->client.' | The Ordinary Agency'))
@section('description', $project->seoDescription($project->summary))
@section('canonical', $canonical)
@section('og_type', 'article')
@if ($project->seoImageUrl())
    @section('og_image', $project->seoImageUrl())
@endif
@if ($project->seoRobots())
    @section('robots', $project->seoRobots())
@endif

@push('schema')
    <x-schema :data="$pageSchema" />
@endpush

@section('content')
    {{-- ─── Header ───────────────────────────────────────────── --}}
    <x-page-header
        :breadcrumbs="[['label' => 'Work', 'url' => route('work')], ['label' => $project->title]]"
        :eyebrow="collect([$project->discipline, $project->industry])->filter()->implode(' · ')"
        :intro="$project->summary"
    >
        {{ $project->title }}

        @if ($project->website_url)
            <x-slot:after>
                <div data-reveal class="mt-10">
                    <x-button :href="$project->website_url" variant="outline-dark" target="_blank" rel="noopener">Visit the live site</x-button>
                </div>
            </x-slot:after>
        @endif
    </x-page-header>

    {{-- ─── Facts + cover ────────────────────────────────────── --}}
    <section class="bg-paper px-5 text-ink sm:px-10">
        <dl data-reveal class="grid grid-cols-2 gap-x-8 gap-y-6 border-t border-border py-8 md:grid-cols-3 lg:grid-cols-6">
            @foreach ($facts as $label => $value)
                <div>
                    <dt class="text-eyebrow uppercase tracking-[0.2em] text-fg-muted">{{ $label }}</dt>
                    <dd class="mt-2">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if ($project->cover_url)
            <div data-clip-reveal class="relative aspect-[16/10] overflow-hidden bg-ink/5">
                <img src="{{ $project->cover_url }}" alt="{{ $project->title }} - {{ $project->discipline }} for {{ $project->client }}" fetchpriority="high" class="h-full w-full object-cover">
            </div>
        @endif
    </section>

    {{-- ─── Results ──────────────────────────────────────────── --}}
    @if ($results)
        <section class="mt-28 bg-ink px-5 py-28 text-paper sm:mt-40 sm:px-10 sm:py-36" aria-labelledby="project-results">
            <x-eyebrow class="text-fg-muted-inverse" data-reveal>Results</x-eyebrow>
            <h2 id="project-results" class="sr-only">Results</h2>
            <dl @class([
                'mt-12 grid grid-cols-1 gap-x-10 sm:grid-cols-2',
                'lg:grid-cols-3' => count($results) === 3,
                'lg:grid-cols-4' => count($results) >= 4,
            ])>
                @foreach ($results as $result)
                    <div data-reveal class="flex flex-col-reverse border-t border-border-inverse py-8">
                        <dt class="mt-4 max-w-xs text-fg-muted-inverse">{{ $result['label'] }}</dt>
                        <dd class="text-[clamp(3rem,6vw,5.5rem)] font-medium leading-[0.9] tracking-[-0.045em] tabular-nums">{{ $result['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endif

    {{-- ─── Challenge / approach / outcome ───────────────────── --}}
    @if ($narrative)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <x-eyebrow number="01" class="text-fg-muted" data-reveal>Overview</x-eyebrow>
            <div class="mt-12">
                @foreach ($narrative as $heading => $text)
                    <div class="grid grid-cols-1 gap-6 border-t border-border py-12 md:grid-cols-12 md:py-16">
                        <span data-reveal class="font-display text-[clamp(2.5rem,5vw,4rem)] font-light leading-none text-fg-muted md:col-span-2">0{{ $loop->iteration }}</span>
                        <h2 data-split-lines class="text-h2 font-medium tracking-[-0.03em] md:col-span-4">{{ $heading }}</h2>
                        <div data-reveal class="max-w-2xl space-y-4 leading-relaxed text-fg-muted md:col-span-6">
                            @foreach (preg_split('/\R{2,}/', trim($text)) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── Scope: deliverables + stack ──────────────────────── --}}
    @if ($project->deliverables || $project->tech_stack)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="grid grid-cols-1 gap-16 border-t border-border pt-16 lg:grid-cols-2">
                @if ($project->deliverables)
                    <div>
                        <x-eyebrow class="text-fg-muted" data-reveal>Scope</x-eyebrow>
                        <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">What we delivered</h2>
                        <ul class="mt-10 border-t border-border">
                            @foreach ($project->deliverables as $deliverable)
                                <li data-reveal class="flex items-start gap-4 border-b border-border py-4">
                                    <x-phosphor-plus-thin class="mt-1 size-4 shrink-0 text-fg-muted" aria-hidden="true" />
                                    <span>{{ $deliverable }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($project->tech_stack)
                    <div>
                        <x-eyebrow class="text-fg-muted" data-reveal>Stack</x-eyebrow>
                        <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Built with</h2>
                        <ul data-reveal class="mt-10 flex flex-wrap gap-2">
                            @foreach ($project->tech_stack as $technology)
                                <li class="rounded-full border border-border px-5 py-2.5 text-sm">{{ $technology }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ─── Story blocks ─────────────────────────────────────── --}}
    @if ($project->content)
        <section class="bg-paper pt-28 text-ink sm:pt-40">
            <x-project-content :blocks="$project->content" />
        </section>
    @endif

    {{-- ─── Gallery ──────────────────────────────────────────── --}}
    @if ($project->gallery_urls)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($project->gallery_urls as $image)
                    <div data-clip-reveal @class(['relative overflow-hidden bg-ink/5', 'aspect-[4/5]' => $loop->odd, 'aspect-[4/5] md:mt-24' => $loop->even])>
                        <img src="{{ $image }}" alt="{{ $project->title }} - image {{ $loop->iteration }}" loading="lazy" class="h-full w-full object-cover">
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── Testimonial ──────────────────────────────────────── --}}
    @if ($project->hasTestimonial())
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <figure class="border-t border-border pt-16">
                <x-phosphor-quotes-thin class="size-12 text-fg-muted" aria-hidden="true" />
                <blockquote data-split-lines class="mt-8 max-w-5xl text-h2 font-medium leading-[1.2] tracking-[-0.03em]">
                    “{{ $project->testimonial_quote }}”
                </blockquote>
                <figcaption data-reveal class="mt-10 text-sm">
                    <span class="font-medium">{{ $project->testimonial_author }}</span>
                    @if ($project->testimonial_role)
                        <span class="text-fg-muted"> - {{ $project->testimonial_role }}</span>
                    @endif
                </figcaption>
            </figure>
        </section>
    @endif

    {{-- ─── Services used ────────────────────────────────────── --}}
    @if ($project->service_pages->isNotEmpty())
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-eyebrow class="text-fg-muted" data-reveal>Services on this project</x-eyebrow>
                    <p data-reveal class="mt-8 max-w-md text-h3 leading-[1.4] tracking-[-0.01em]">Need something similar? Here’s what went into it.</p>
                </div>
                <ul class="lg:col-span-6 lg:col-start-7">
                    @foreach ($project->service_pages as $service)
                        <li data-reveal class="border-b border-border first:border-t">
                            <a href="{{ route('services.show', $service->slug) }}" class="group flex items-center justify-between gap-4 py-5">
                                <span class="text-h3 font-medium tracking-[-0.03em] transition-transform duration-500 ease-expo group-hover:translate-x-2">{{ $service->name }}</span>
                                <x-phosphor-arrow-up-right-thin class="size-5 shrink-0 transition-transform duration-500 ease-expo group-hover:rotate-45" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ─── Industry landing page (manufacturing proof projects only) ─── --}}
    @if ($showsManufacturingLink)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="flex flex-col gap-6 border-t border-border pt-10 md:flex-row md:items-center md:justify-between">
                <p data-reveal class="max-w-xl text-h3 font-medium leading-[1.3] tracking-[-0.02em]">Run a manufacturing or B2B business in Gujarat?</p>
                <a href="{{ route('industries.manufacturing') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                    Websites for manufacturers <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
            </div>
        </section>
    @endif

    {{-- ─── Related work ─────────────────────────────────────── --}}
    @if ($relatedProjects->isNotEmpty())
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <div class="flex flex-col gap-8 border-t border-border pt-16 md:flex-row md:items-end md:justify-between">
                <div>
                    <x-eyebrow class="text-fg-muted" data-reveal>More like this</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Related <span class="accent">work</span></h2>
                </div>
                <a href="{{ route('work') }}" data-reveal class="link-line self-start text-sm md:self-auto">
                    See all work <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
            </div>
            <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-16 md:grid-cols-2">
                @foreach ($relatedProjects as $related)
                    <x-work-card :project="$related" aspect="aspect-[4/3]" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ─── Next project ─────────────────────────────────────── --}}
    @if ($nextProject)
        <section class="bg-paper px-5 pt-28 text-ink sm:px-10 sm:pt-40">
            <a href="{{ route('work.show', $nextProject->slug) }}" data-cursor="Next" class="group block border-t border-border pt-10">
                <x-eyebrow class="text-fg-muted">Next project</x-eyebrow>
                <span class="mt-6 flex items-end justify-between gap-6">
                    <span class="text-display font-medium leading-[0.95] tracking-[-0.045em] transition-transform duration-700 ease-expo group-hover:translate-x-4">{{ $nextProject->title }}</span>
                    <x-phosphor-arrow-right-thin class="size-[clamp(2rem,5vw,4.5rem)] shrink-0 transition-transform duration-700 ease-expo group-hover:translate-x-2" aria-hidden="true" />
                </span>
                <span class="mt-4 block text-fg-muted">{{ $nextProject->client }} - {{ $nextProject->discipline }}</span>
            </a>
        </section>
    @endif

    <div class="bg-paper pb-28 sm:pb-40" aria-hidden="true"></div>

    <x-cta-band label="Start your project" :href="route('contact', ['service' => $project->service_pages->first()?->name])">
        Have a project like this <span class="accent">in mind?</span>
    </x-cta-band>
@endsection
