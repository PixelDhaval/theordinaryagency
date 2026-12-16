@extends('layouts.app')

@php
    $isFiltered = $search !== '' || $activeDiscipline;
    $activeSlug = $activeDiscipline ? Str::slug($activeDiscipline) : null;

    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Our work',
        'url' => route('work'),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $projects->getCollection()->values()->map(fn ($project, $index) => [
                '@type' => 'ListItem',
                'position' => $projects->firstItem() + $index,
                'url' => route('work.show', $project->slug),
                'name' => $project->title,
            ])->all(),
        ],
    ];
@endphp

@section('title', 'Our Work | Website, Software & SEO Case Studies'.($projects->currentPage() > 1 ? ' - Page '.$projects->currentPage() : ''))
@section('description', 'Websites, online stores, CRMs, ERPs, SaaS and SEO projects - see the work and the thinking behind it, then start your own.')
@section('canonical', request()->fullUrlWithoutQuery(['q']))
@if ($search !== '')
    @section('robots', 'noindex, follow')
@endif

@push('schema')
    <x-schema :data="$pageSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Work']]"
        eyebrow="Work"
        intro="A selection of projects across websites, e-commerce, business software and SEO."
    >
        Our <span class="accent">work</span>
    </x-page-header>

    <section id="results" class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        @if ($hasAnyProjects)
            <x-listing-filters
                :action="route('work')"
                :search="$search"
                :options="$disciplines"
                param="discipline"
                :active="$activeSlug"
                placeholder="Search projects or clients"
                label="Filter projects by discipline"
                data-reveal
            />

            @if ($isFiltered)
                <p class="mt-8 text-sm text-fg-muted" aria-live="polite">
                    {{ trans_choice(':count project|:count projects', $projects->total(), ['count' => $projects->total()]) }}
                    @if ($search !== '') for “{{ $search }}” @endif
                    @if ($activeDiscipline) in {{ $activeDiscipline }} @endif
                    · <a href="{{ route('work') }}" class="link-line text-ink">Clear</a>
                </p>
            @endif

            @if ($projects->isNotEmpty())
                @if ($leadProject)
                    <article class="group mt-16">
                        <a href="{{ route('work.show', $leadProject->slug) }}" data-cursor="View" class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-end">
                            <div data-clip-reveal class="relative aspect-[16/10] overflow-hidden bg-ink/5 lg:col-span-8">
                                <img src="{{ $leadProject->cover_url }}" alt="{{ $leadProject->title }} - {{ $leadProject->discipline }} for {{ $leadProject->client }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1400ms] ease-expo group-hover:scale-105">
                                <span class="absolute left-4 top-4 rounded-full bg-paper/90 px-3 py-1.5 text-eyebrow uppercase tracking-[0.2em] text-ink backdrop-blur-sm">Featured</span>
                            </div>
                            <div class="lg:col-span-4">
                                <p data-reveal class="text-eyebrow uppercase tracking-[0.25em] text-fg-muted">{{ collect([$leadProject->discipline, $leadProject->industry])->filter()->implode(' · ') }}</p>
                                <h2 data-split-lines class="mt-6 text-h1 font-medium leading-[1] tracking-[-0.035em]">
                                    <span class="link-line">{{ $leadProject->title }}</span>
                                </h2>
                                <p data-reveal class="mt-6 text-fg-muted"><span class="text-ink">{{ $leadProject->client }}</span> - {{ $leadProject->summary }}</p>
                                @if ($leadProject->results)
                                    <dl data-reveal class="mt-8 grid grid-cols-2 gap-6 border-t border-border pt-6">
                                        @foreach (array_slice($leadProject->results, 0, 2) as $result)
                                            <div class="flex flex-col-reverse">
                                                <dt class="mt-2 text-sm text-fg-muted">{{ $result['label'] }}</dt>
                                                <dd class="text-h1 font-medium leading-none tracking-[-0.04em] tabular-nums">{{ $result['value'] }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                @endif
                                <span data-reveal class="link-line mt-8 inline-flex text-sm">Read the case study <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" /></span>
                            </div>
                        </a>
                    </article>
                @endif

                <div @class(['grid grid-cols-1 gap-x-10 gap-y-20 md:grid-cols-2', 'mt-16' => ! $leadProject, 'mt-28 border-t border-border pt-16 sm:mt-40' => $leadProject])>
                    @foreach ($gridProjects as $project)
                        <div @class(['md:mt-32' => $loop->even])>
                            <x-work-card :project="$project" :aspect="$loop->even ? 'aspect-[4/3]' : 'aspect-[4/5]'" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-24">
                    {{ $projects->fragment('results')->links('pagination.agency') }}
                </div>
            @else
                <div class="py-24">
                    <p class="max-w-xl text-h3 leading-[1.45] text-fg-muted">No projects match that search.</p>
                    <div class="mt-8">
                        <x-button :href="route('work')" variant="outline-dark">See all work</x-button>
                    </div>
                </div>
            @endif
        @else
            <div class="border-t border-border pt-16">
                <p data-reveal class="max-w-xl text-h3 leading-[1.45] text-fg-muted">
                    Case studies are on their way. In the meantime, see what each service includes.
                </p>
                <div data-reveal class="mt-10">
                    <x-button :href="route('services')" variant="outline-dark">Explore our services</x-button>
                </div>
            </div>
        @endif
    </section>

    <x-cta-band label="Start your project">
        Have a project like this <span class="accent">in mind?</span>
    </x-cta-band>
@endsection
