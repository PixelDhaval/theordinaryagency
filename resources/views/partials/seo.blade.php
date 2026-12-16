@php
    // Inline @section values are already HTML-escaped by Blade, so they are echoed raw below.
    $siteName = config('agency.name');
    $pageTitle = trim($__env->yieldContent('title')) ?: e($siteName.' - Web & Software Development Studio');
    $pageDescription = trim($__env->yieldContent('description')) ?: e('Websites, online stores, CRMs, ERPs, SaaS and SEO, designed and built in-house by one studio. See what we build, then book a call to start.');
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $robots = trim($__env->yieldContent('robots')) ?: (app()->isProduction() ? 'index, follow, max-image-preview:large' : 'noindex, nofollow');
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset(config('agency.og_image'));

    $organization = array_filter([
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('img/logo/logo-light.png'),
        'description' => 'A web and software development studio building websites, e-commerce stores, CRMs, ERPs, SaaS products and SEO programmes.',
        'areaServed' => config('agency.area_served'),
        'knowsAbout' => \App\Support\ServiceCatalog::all()->pluck('name')->all(),
        'owns' => \App\Support\ProductCatalog::all()->map(fn ($product) => [
            '@type' => 'SoftwareApplication',
            'name' => $product->name,
            'url' => route('products.show', $product->slug),
        ])->all(),
        'email' => config('agency.email'),
        'telephone' => config('agency.phone'),
        'sameAs' => array_values(config('agency.social')) ?: null,
    ]);

    $siteSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $organization,
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
                'url' => url('/'),
                'name' => $siteName,
                'publisher' => ['@id' => url('/').'#organization'],
            ],
        ],
    ];
@endphp

<title>{!! $pageTitle !!}</title>
<meta name="description" content="{!! $pageDescription !!}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="{!! $pageTitle !!}">
<meta property="og:description" content="{!! $pageDescription !!}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{!! $pageTitle !!}">
<meta name="twitter:description" content="{!! $pageDescription !!}">
<meta name="twitter:image" content="{{ $ogImage }}">

<x-schema :data="$siteSchema" />
