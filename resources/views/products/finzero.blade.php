@extends('layouts.app')

@section('title', $product->meta_title)
@section('description', $product->meta_description)
@section('og_image', asset($product->thumbnail))

{{-- Dedicated FinZero page. Copy mirrors content/pages/products/finzero.md, taken from the live product site. --}}
@php
    $site = $product->url;
    $trialUrl = $site.'/app/register';
    $demoUrl = $site.'/contact';

    $compliance = [
        'GSTR-1 & GSTR-3B', 'GSTR-2B matching', 'E-invoice (IRN)', 'E-way bill', 'TDS / TCS & 26Q', 'PF, ESI & PT',
        'Form 16 & 24Q', 'MSME 43B(h)', 'UPI QR on invoices', 'Reverse charge', 'Exports under LUT', 'Tally import',
    ];

    $workflows = [
        ['label' => 'Invoices', 'image' => 'img/products/finzero/invoice-dark.webp', 'alt' => 'A FinZero tax invoice showing the CGST and SGST split, e-invoice and e-way bill details and the total', 'title' => 'Every invoice posts as you save it', 'text' => 'CGST and SGST or IGST from the place of supply, payments and notes against the bill, and the outstanding always in view.', 'points' => ['Quotation → order → challan → invoice', 'UPI QR and payment link for the balance', 'A4, A5 and thermal layouts with your logo']],
        ['label' => 'GST returns', 'image' => 'img/products/finzero/gstr3b-dark.webp', 'alt' => 'A GSTR-3B summary return in FinZero with the tax liability paid through input tax credit', 'title' => 'GSTR-1 and GSTR-3B, already done', 'text' => 'Returns are built from your documents, with the ITC set-off worked out under the rules and JSON ready for the GST offline tool.', 'points' => ['Purchases matched against GSTR-2B', 'Set-off journal and challan from the return', 'Due dates for every GSTIN on the dashboard']],
        ['label' => 'Find anything', 'image' => 'img/products/finzero/search-dark.webp', 'alt' => 'FinZero search for a party name matching customers, invoices and vouchers with amounts due', 'title' => 'Type a name, GSTIN or number', 'text' => 'Search across customers, items, invoices, vouchers and ledgers at once, with balances, status and amounts due right in the results.', 'points' => ['Matches GSTIN, HSN, phone, UTR and cheque numbers', 'Pickers show stock, rates and balances', 'Keyboard first: Ctrl + K']],
        ['label' => 'Reports', 'image' => 'img/products/finzero/reports-dark.webp', 'alt' => 'The FinZero reports menu covering accounts, outstanding, MSME dues and stock', 'title' => 'Statements you can sign off', 'text' => 'Day book to balance sheet with stock valued at weighted average, plus outstanding, cost centres, budgets and group consolidation.', 'points' => ['Trial balance, P&L and balance sheet', 'Outstanding with ageing and MSME 43B(h)', 'Print or save any report as PDF']],
    ];

    $modules = [
        ['name' => 'Billing', 'text' => 'Invoices, bills, notes, orders, challans and recurring invoices.'],
        ['name' => 'GST returns', 'text' => 'GSTR-1, 3B, 2B matching, ITC register and RCM.'],
        ['name' => 'E-invoice & e-way bill', 'text' => 'IRN, signed QR and e-way bills from the invoice.'],
        ['name' => 'Stock & POS', 'text' => 'Godowns, batches, BOM, barcodes and counter billing.'],
        ['name' => 'Banking', 'text' => 'Statement import, auto-matching, BRS and cheques.'],
        ['name' => 'TDS & TCS', 'text' => 'Deducted on the bill, deposited by challan, 26Q data.'],
        ['name' => 'Payroll', 'text' => 'PF, ESI, PT, LWF, TDS on salary, payslips and Form 16.'],
        ['name' => 'Assets & currencies', 'text' => 'Depreciation runs, foreign invoices and cost centres.'],
    ];

    $solutions = [
        ['name' => 'Retail & counter billing', 'who' => 'Kirana, supermarkets, pharmacies, apparel', 'line' => 'Bill fast at the counter. Know your stock by evening.', 'path' => '/solutions/retail'],
        ['name' => 'Wholesale & distribution', 'who' => 'Traders, distributors, stockists', 'line' => 'From the order to the e-way bill to the payment, in one flow.', 'path' => '/solutions/wholesale'],
        ['name' => 'Manufacturing', 'who' => 'Small factories and workshops', 'line' => 'Know what a finished unit really costs you.', 'path' => '/solutions/manufacturing'],
        ['name' => 'Services & professionals', 'who' => 'Agencies, consultants, IT and professional firms', 'line' => 'Retainers that bill themselves. TDS that adds up.', 'path' => '/solutions/services'],
        ['name' => 'Transport & logistics', 'who' => 'Transporters, GTAs, couriers, forwarders', 'line' => 'Every LR, container and AWB on the bill - and searchable later.', 'path' => '/solutions/logistics'],
        ['name' => 'Accountants & CAs', 'who' => 'Practices handling many clients', 'line' => 'All your clients’ books from one login, with roles and a full audit trail.', 'path' => '/accountants'],
    ];

    $registrations = [
        ['name' => 'Not registered', 'text' => 'Plain invoices, books and outstanding. No tax fields, no HSN, no returns.'],
        ['name' => 'Composition', 'text' => 'Bills of supply without tax, CMP-08 and GSTR-4 dates, no ITC screens.'],
        ['name' => 'Regular GST', 'text' => 'Tax invoices, ITC, GSTR-1, 3B and 2B matching for every GSTIN you hold.'],
    ];

    $tallySteps = [
        ['title' => 'Export from Tally', 'text' => 'Export the masters and, if you want history, the day book in XML format.'],
        ['title' => 'Preview in FinZero', 'text' => 'Settings → Import from Tally shows what will come across before anything is saved.'],
        ['title' => 'Import and review', 'text' => 'Masters and vouchers are posted; problems stay listed in the import history, and nothing is posted twice.'],
    ];

    $tallyImports = ['Groups', 'Ledgers with opening balances', 'Customers and vendors with GSTINs', 'Stock items with HSN and GST rate', 'Day book vouchers (optional)'];

    $faq = [
        ['question' => 'How does the free trial work?', 'answer' => 'Every new company gets 14 days of the Professional plan, without a card. Choose a plan any time during the trial. If you do not, the company turns read-only when the trial ends: you can still see and print everything, and nothing is deleted.'],
        ['question' => 'My business is not registered for GST. Is FinZero for me?', 'answer' => 'Yes. Without a GST registration you get bills of supply, books and reports without any GST return screens. When you register, add the GSTIN and the GST features appear.'],
        ['question' => 'Can my accountant work on our books?', 'answer' => 'Yes. Invite them from the Members screen with the role they need, such as accountant or auditor. Accountants see all the companies they are invited to with one login.'],
        ['question' => 'Which Tally versions can I import from?', 'answer' => 'Tally ERP 9 and TallyPrime XML exports, in UTF-16 or UTF-8. Vouchers that were already imported are skipped, so you can bring the day book across month by month.'],
    ];

    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $product->name,
        'applicationCategory' => $product->application_category,
        'operatingSystem' => 'Web',
        'description' => $product->meta_description,
        'url' => route('products.show', $product->slug),
        'sameAs' => [$site],
        'creator' => ['@id' => url('/').'#organization'],
        'publisher' => ['@id' => url('/').'#organization'],
        'image' => asset($product->thumbnail),
        'screenshot' => collect($workflows)->map(fn (array $workflow) => asset($workflow['image']))->all(),
        'featureList' => collect($modules)->pluck('name')->all(),
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faq)->map(fn (array $item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
        ])->all(),
    ];
@endphp

@push('schema')
    <x-schema :data="$productSchema" />
    <x-schema :data="$faqSchema" />
@endpush

@section('content')
    {{-- ─── Hero ─────────────────────────────────────────────── --}}
    <x-page-header
        :breadcrumbs="[['label' => 'Products', 'url' => route('products')], ['label' => $product->name]]"
        eyebrow="FinZero · Made for Indian GST, TDS and payroll"
        :intro="$product->intro"
    >
        Billing, books and returns. <span class="accent">One place.</span>

        <x-slot:after>
            <div data-reveal class="mt-12 flex flex-wrap items-center gap-4">
                <x-button :href="$trialUrl">Start free trial</x-button>
                <x-button :href="$demoUrl" variant="outline-dark">Book a demo</x-button>
            </div>
            <ul data-reveal class="mt-8 flex flex-wrap gap-x-8 gap-y-2 text-sm text-fg-muted">
                @foreach (['14-day free trial', 'No card needed', 'Nothing is ever deleted'] as $promise)
                    <li class="flex items-center gap-2"><x-phosphor-check-thin class="size-4 text-ink" aria-hidden="true" />{{ $promise }}</li>
                @endforeach
            </ul>
        </x-slot:after>
    </x-page-header>

    {{-- ─── Compliance coverage ──────────────────────────────── --}}
    <section class="bg-paper px-5 text-ink sm:px-10" aria-labelledby="finzero-compliance">
        <div data-clip-reveal class="bg-ink p-6 text-paper sm:p-10">
            <div class="flex items-center justify-between gap-6">
                <img src="{{ asset($product->logo) }}" alt="FinZero" width="164" height="40" class="block h-8 w-auto sm:h-11">
                <a href="{{ $site }}" class="link-line text-sm text-paper">finzero.theordinaryagency.com <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" /></a>
            </div>
            <figure class="mt-8 overflow-hidden border border-border-inverse sm:mt-10">
                <img src="{{ asset($product->thumbnail) }}" alt="The FinZero dashboard showing receivables, payables, bank balance, customers to follow up and upcoming GST due dates" width="2880" height="1800" fetchpriority="high" decoding="async" class="block aspect-[16/10] w-full object-cover object-left-top">
            </figure>
            <h2 id="finzero-compliance" class="mt-10 text-eyebrow uppercase tracking-[0.25em] text-fg-muted-inverse">Indian compliance, built in</h2>
            <ul class="mt-6 grid grid-cols-2 gap-px border border-border-inverse bg-border-inverse sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($compliance as $item)
                    <li data-reveal class="bg-ink px-4 py-4 text-sm">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ─── See it work ──────────────────────────────────────── --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="01" class="text-fg-muted" data-reveal>See it work</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">From the first invoice <span class="accent">to the filed return</span></h2>
            </div>
            <p data-reveal class="max-w-md self-end text-fg-muted lg:col-span-5 lg:col-start-8">
                Every document posts to the books as you save it, so reports, outstanding and GST returns are never a month behind.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-x-10 gap-y-20 md:grid-cols-2">
            @foreach ($workflows as $workflow)
                <article data-reveal class="flex flex-col">
                    <div class="overflow-hidden bg-ink p-2 sm:p-3">
                        <img src="{{ asset($workflow['image']) }}" alt="{{ $workflow['alt'] }}" width="2880" height="1800" loading="lazy" decoding="async" class="block aspect-[16/10] w-full object-cover object-left-top">
                    </div>
                    <p class="mt-8 border-t border-border pt-6 text-eyebrow uppercase tracking-[0.25em] text-fg-muted"><span class="tabular-nums">0{{ $loop->iteration }}</span> · {{ $workflow['label'] }}</p>
                    <h3 class="mt-6 text-h3 font-medium tracking-[-0.03em]">{{ $workflow['title'] }}</h3>
                    <p class="mt-4 text-sm leading-relaxed text-fg-muted">{{ $workflow['text'] }}</p>
                    <ul class="mt-6 border-t border-border">
                        @foreach ($workflow['points'] as $point)
                            <li class="flex items-start gap-3 border-b border-border py-3 text-sm">
                                <x-phosphor-plus-thin class="mt-0.5 size-4 shrink-0 text-fg-muted" aria-hidden="true" />
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ─── Modules ──────────────────────────────────────────── --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <x-eyebrow number="02" class="text-fg-muted-inverse" data-reveal>One set of books</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Everything runs <span class="accent">on the same ledger</span></h2>
            </div>
            <p data-reveal class="max-w-md self-end text-fg-muted-inverse lg:col-span-5 lg:col-start-8">
                Switch on only what you use. The menu stays short, and the parts you add later already know your customers, items and balances.
            </p>
        </div>

        <dl class="mt-16 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($modules as $module)
                <div data-reveal class="border-t border-border-inverse py-8">
                    <dt class="text-h3 font-medium tracking-[-0.03em]">{{ $module['name'] }}</dt>
                    <dd class="mt-3 text-sm leading-relaxed text-fg-muted-inverse">{{ $module['text'] }}</dd>
                </div>
            @endforeach
        </dl>

        <a href="{{ $site }}/features" data-reveal class="link-line mt-8 inline-flex text-sm">
            See all features on finzero <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
        </a>
    </section>

    {{-- ─── Solutions ────────────────────────────────────────── --}}
    <section class="bg-paper px-5 py-28 text-ink sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow number="03" class="text-fg-muted" data-reveal>Solutions</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Shaped around <span class="accent">how you trade</span></h2>
                <p data-reveal class="mt-6 max-w-sm text-fg-muted">The same books, set up for the way your business works: fields, screens and prints that fit your paperwork.</p>
            </div>
            <ul class="lg:col-span-7 lg:col-start-6">
                @foreach ($solutions as $solution)
                    <li data-reveal class="border-b border-border first:border-t">
                        <a href="{{ $site.$solution['path'] }}" class="group grid grid-cols-1 gap-2 py-6 sm:grid-cols-12 sm:items-baseline sm:gap-6">
                            <span class="sm:col-span-5">
                                <span class="block text-h3 font-medium tracking-[-0.03em] transition-transform duration-500 ease-expo group-hover:translate-x-2">{{ $solution['name'] }}</span>
                                <span class="mt-1 block text-sm text-fg-muted">{{ $solution['who'] }}</span>
                            </span>
                            <span class="flex items-start justify-between gap-4 text-fg-muted sm:col-span-7">
                                {{ $solution['line'] }}
                                <x-phosphor-arrow-up-right-thin class="size-5 shrink-0 text-ink transition-transform duration-500 ease-expo group-hover:rotate-45" aria-hidden="true" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ─── Fits your registration ───────────────────────────── --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="border-t border-border pt-16">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <x-eyebrow number="04" class="text-fg-muted" data-reveal>Fits your registration</x-eyebrow>
                    <h2 data-split-lines class="mt-8 text-h2 font-medium leading-[1.05] tracking-[-0.03em]">No GST screens <span class="accent">you don’t need</span></h2>
                </div>
                <p data-reveal class="max-w-md self-end text-fg-muted lg:col-span-5 lg:col-start-8">
                    FinZero reads your GST registration and shows only what applies. Register later and the GST features appear on their own.
                </p>
            </div>
            <ol class="mt-16 grid grid-cols-1 gap-x-8 md:grid-cols-3">
                @foreach ($registrations as $registration)
                    <li data-reveal class="border-t border-border py-8">
                        <span class="font-display text-[clamp(3rem,5vw,4.5rem)] font-light leading-none text-fg-muted">0{{ $loop->iteration }}</span>
                        <h3 class="mt-6 text-h3 font-medium tracking-[-0.03em]">{{ $registration['name'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-fg-muted">{{ $registration['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ─── Switch from Tally ────────────────────────────────── --}}
    <section class="bg-ink px-5 py-28 text-paper sm:px-10 sm:py-40">
        <div class="grid grid-cols-1 gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow number="05" class="text-fg-muted-inverse" data-reveal>Switch from Tally</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h1 font-medium leading-[1] tracking-[-0.035em]">Bring your books across. <span class="accent">Don’t retype them.</span></h2>
                <p data-reveal class="mt-8 max-w-md text-fg-muted-inverse">Export XML from Tally ERP 9 or TallyPrime, check the preview, import. Anything that needs a decision is listed for you.</p>
                <div data-reveal class="mt-10">
                    <x-button :href="$site.'/switch-from-tally'" variant="outline-light">How the import works</x-button>
                </div>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <ol>
                    @foreach ($tallySteps as $step)
                        <li data-reveal class="grid grid-cols-12 gap-4 border-t border-border-inverse py-6">
                            <span class="col-span-2 font-display text-h2 font-light leading-none text-paper/80">{{ $loop->iteration }}</span>
                            <span class="col-span-10">
                                <span class="block text-h3 font-medium tracking-[-0.03em]">{{ $step['title'] }}</span>
                                <span class="mt-2 block text-sm leading-relaxed text-fg-muted-inverse">{{ $step['text'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
                <p data-reveal class="mt-10 text-eyebrow uppercase tracking-[0.25em] text-fg-muted-inverse">What comes across</p>
                <ul data-reveal class="mt-4 flex flex-wrap gap-2">
                    @foreach ($tallyImports as $import)
                        <li class="rounded-full border border-border-inverse px-4 py-2 text-sm">{{ $import }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ─── FAQ ──────────────────────────────────────────────── --}}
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
                        <p class="max-w-2xl pb-8 text-fg-muted">{{ $item['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Built by The Ordinary Agency ─────────────────────── --}}
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-16 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-eyebrow class="text-fg-muted" data-reveal>Built by The Ordinary Agency</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">The team behind FinZero <span class="accent">builds for clients, too.</span></h2>
                <p data-reveal class="mt-6 max-w-md text-fg-muted">
                    FinZero is designed, built and maintained by our studio. If you need accounting tied into a custom CRM, ERP or SaaS product, that’s work we do for clients.
                </p>
                <a data-reveal href="{{ route('contact', ['service' => $product->name]) }}" class="link-line mt-6 inline-flex text-sm">
                    Talk to us about FinZero <x-phosphor-arrow-up-right-thin class="size-4" aria-hidden="true" />
                </a>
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

    <x-cta-band eyebrow="Try it today" text="Every Professional feature free for 14 days, no card needed. If you don’t subscribe, the company turns read-only and nothing is deleted." label="Start free trial" :href="$trialUrl">
        Your books, your returns, <span class="accent">one place.</span>
    </x-cta-band>
@endsection
