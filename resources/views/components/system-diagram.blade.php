@props([
    'word',
    'nodes' => [],
    'label' => null,
    'figure' => null,
])

{{-- Typographic hero graphic for service and product pages: a display word over a simple flow (see seo/content/GRAPHICS.md). --}}
<figure data-clip-reveal
        role="img"
        aria-label="{{ $word }}: {{ implode(', ', $nodes) }}"
        {{ $attributes->class('relative flex aspect-[4/5] flex-col justify-between overflow-hidden bg-ink p-6 text-paper sm:aspect-[16/9] sm:p-10 lg:aspect-[21/9]') }}>
    <div class="flex items-start justify-between text-eyebrow uppercase tracking-[0.25em] text-fg-muted-inverse" aria-hidden="true">
        <span>{{ $label }}</span>
        @if ($figure)
            <span class="hidden sm:inline">(Fig. {{ $figure }})</span>
        @endif
    </div>

    <p class="font-display text-[clamp(4.5rem,16vw,14rem)] font-light leading-[0.85] tracking-[-0.03em]" aria-hidden="true">{{ $word }}</p>

    <ol class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-0" aria-hidden="true">
        @foreach ($nodes as $node)
            <li data-reveal class="flex flex-col gap-2 sm:flex-1 sm:flex-row sm:items-center">
                <span class="block border border-border-inverse px-4 py-3 text-sm sm:flex-1">
                    <span class="mr-2 tabular-nums text-fg-muted-inverse">0{{ $loop->iteration }}</span>{{ $node }}
                </span>
                @unless ($loop->last)
                    <x-phosphor-arrow-right-thin class="hidden size-5 shrink-0 text-fg-muted-inverse sm:mx-3 sm:block" />
                    <x-phosphor-arrow-down-thin class="ml-4 size-4 shrink-0 text-fg-muted-inverse sm:hidden" />
                @endunless
            </li>
        @endforeach
    </ol>
</figure>
