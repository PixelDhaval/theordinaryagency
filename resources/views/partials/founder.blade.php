{{-- "Who you'll work with": renders only once a real name is set in config/agency.php (founder), never a placeholder. --}}
@php($founder = config('agency.founder'))

@if (filled($founder['name'] ?? null))
    <section class="bg-paper px-5 pb-28 text-ink sm:px-10 sm:pb-40">
        <div class="grid grid-cols-1 gap-12 border-t border-border pt-16 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-eyebrow class="text-fg-muted" data-reveal>People</x-eyebrow>
                <h2 data-split-lines class="mt-8 text-h2 font-medium tracking-[-0.03em]">Who you’ll <span class="accent">work with</span></h2>
            </div>
            <div class="flex flex-col gap-8 sm:flex-row sm:items-start lg:col-span-7 lg:col-start-6">
                @if (filled($founder['photo'] ?? null))
                    <div data-clip-reveal class="relative aspect-[4/5] w-40 shrink-0 overflow-hidden bg-ink/5">
                        <img src="{{ asset($founder['photo']) }}" alt="{{ $founder['name'] }}, {{ $founder['role'] }} at The Ordinary Agency" width="320" height="400" loading="lazy" class="h-full w-full object-cover">
                    </div>
                @endif
                <div data-reveal>
                    <p class="text-h3 font-medium tracking-[-0.02em]">{{ $founder['name'] }}</p>
                    <p class="mt-1 text-eyebrow uppercase tracking-[0.2em] text-fg-muted">{{ $founder['role'] }}</p>
                    @if (filled($founder['bio'] ?? null))
                        <p class="mt-6 max-w-xl leading-relaxed text-fg-muted">{{ $founder['bio'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
