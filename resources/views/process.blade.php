@extends('layouts.app')

@section('title', 'Our Process | How We Build | The Ordinary Agency')
@section('description', 'From discovery to launch and support: see exactly how a website, software or SEO project with us runs, step by step, before you book a call.')

@php
    $steps = [
        ['title' => 'Discovery', 'text' => 'We start with your goals, users and constraints. For a website, that means your audience and the pages that already bring in traffic. For a CRM or ERP, it means sitting with the people who’ll use it every day. For SaaS, it means agreeing the smallest version worth launching.'],
        ['title' => 'Design', 'text' => 'We plan the structure - sitemap, data model or user flows - then design the key screens. You review the plan and the designs before anything is built, so changes are cheap.'],
        ['title' => 'Build', 'text' => 'We develop in short cycles and share working builds you can click through, not just status updates. Testing, integrations and SEO foundations happen during the build, not after it.'],
        ['title' => 'Launch & Support', 'text' => 'We deploy, migrate data, set up redirects and monitoring, and walk your team through everything. After launch we stay on for fixes, improvements and the next phase.'],
    ];

    $needs = [
        'A clear sense of your goals and who the product is for',
        'Access to existing systems, data and accounts we’ll be working with',
        'A single decision-maker for approvals',
        'Timely feedback during reviews - this is the biggest factor in keeping a project on schedule',
    ];

    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'How we work',
        'url' => route('process'),
        'description' => 'The four-step process behind every project: discovery, design, build, and launch and support.',
        'isPartOf' => ['@id' => url('/').'#website'],
    ];
@endphp

@push('schema')
    <x-schema :data="$pageSchema" />
@endpush

@section('content')
    <x-page-header
        :breadcrumbs="[['label' => 'Process']]"
        eyebrow="Process"
        intro="The same four-step process runs under every project - a website, an online store, a CRM or ERP, a SaaS product or an SEO engagement. What changes is what happens inside each step."
    >
        How we <span class="accent">work</span>
    </x-page-header>

    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <ol>
            @foreach ($steps as $step)
                <li class="grid grid-cols-1 gap-6 border-t border-border py-12 md:grid-cols-12 md:py-16">
                    <span data-reveal class="font-display text-[clamp(3.5rem,8vw,7rem)] font-light leading-[0.85] md:col-span-3">0{{ $loop->iteration }}</span>
                    <h2 data-split-lines class="text-h2 font-medium tracking-[-0.03em] md:col-span-4">{{ $step['title'] }}</h2>
                    <p data-reveal class="leading-relaxed text-fg-muted md:col-span-5">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted-inverse" data-reveal>From you</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">What we need <span class="accent">from you</span></h2>
            </div>
            <ul class="lg:col-span-6 lg:col-start-7">
                @foreach ($needs as $need)
                    <li data-reveal class="flex items-start gap-4 border-b border-border-inverse py-6 first:border-t">
                        <x-phosphor-plus-thin class="mt-1 size-4 shrink-0 text-fg-muted-inverse" aria-hidden="true" />
                        <span>{{ $need }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="flex flex-col gap-10 md:flex-row md:items-end md:justify-between">
            <div>
                <x-eyebrow class="text-fg-muted" data-reveal>Timelines</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">How long <span class="accent">does it take?</span></h2>
                <p data-reveal class="mt-6 max-w-lg text-fg-muted">
                    Timelines depend on scope, and we agree a schedule with milestones after discovery. See each <a href="{{ route('services') }}" class="link-line text-ink">service page</a> for what drives the timeline, or ask directly on a call.
                </p>
            </div>
            <div data-reveal>
                <x-button :href="route('work')" variant="outline-dark">See the process in action</x-button>
            </div>
        </div>
    </section>

    <x-cta-band>
        Ready when <span class="accent">you are.</span>
    </x-cta-band>
@endsection
