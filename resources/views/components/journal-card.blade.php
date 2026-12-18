@props([
    'post',
])

<article {{ $attributes->class(['group']) }}>
    <a href="{{ route('journal.show', $post->slug) }}" data-cursor="Read" class="block">
        <div data-clip-reveal class="relative aspect-[4/3] overflow-hidden bg-ink/5">
            @if ($post->cover_url)
                <img src="{{ $post->cover_url }}"
                     alt=""
                     loading="lazy"
                     class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1400ms] ease-expo group-hover:scale-105">
            @else
                {{-- Typographic cover for articles without an image, in the style of the service graphics. --}}
                <div class="absolute inset-0 flex flex-col justify-between bg-ink p-6 text-paper sm:p-8" aria-hidden="true">
                    <span class="text-eyebrow uppercase tracking-[0.25em] text-fg-muted-inverse">{{ $post->category?->name ?? 'Journal' }}</span>
                    <span class="line-clamp-4 font-display text-[clamp(1.5rem,2.6vw,2.5rem)] font-light leading-[1.05] tracking-[-0.02em] transition-transform duration-[1400ms] ease-expo group-hover:translate-x-2">{{ $post->title }}</span>
                </div>
            @endif
        </div>

        <div data-reveal class="mt-6">
            <p class="flex items-center gap-3 text-eyebrow uppercase tracking-[0.2em] text-fg-muted">
                @if ($post->category)
                    <span>{{ $post->category->name }}</span>
                    <span class="h-px w-4 bg-current opacity-40"></span>
                @endif
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
            </p>

            <h3 class="mt-4 text-h3 font-medium leading-[1.2] tracking-[-0.025em] transition-colors duration-500 group-hover:text-fg-muted">
                {{ $post->title }}
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-fg-muted">{{ $post->excerpt }}</p>

            <span class="mt-6 inline-flex items-center gap-2 text-sm">
                <span class="roll"><span>Read article</span><span aria-hidden="true">Read article</span></span>
                <span class="text-fg-muted">· {{ $post->reading_time }} min</span>
                <x-phosphor-arrow-right-thin class="size-4 transition-transform duration-500 ease-expo group-hover:translate-x-1" aria-hidden="true" />
            </span>
        </div>
    </a>
</article>
