<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The Shyam Granite website case study (https://shyamgranite.com), with device mockups and scroll-through videos
 * captured from the live site. Safe to run in production and to re-run: it updates the `shyam-granite` project in
 * place and refreshes its media, keeping the original publish date.
 *
 *     php artisan db:seed --class=ShyamGraniteCaseStudySeeder --force
 *
 * Copy only states what is visible on the live site. Add real results and a client testimonial from /admin once
 * the client has shared them.
 */
class ShyamGraniteCaseStudySeeder extends Seeder
{
    public const SLUG = 'shyam-granite';

    private const MEDIA_SOURCE = 'seeders/media/shyam-granite';

    private const MEDIA_DIRECTORY = 'projects/shyam-granite';

    public function run(): void
    {
        $project = Project::firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Shyam Granite',
            'client' => 'Shyam Granite',
            'industry' => 'Building Materials',
            'discipline' => 'Website Development',
            'services' => ['Website Development', 'CMS Website Development'],
            'year' => 2026,
            'website_url' => 'https://shyamgranite.com',
            'summary' => 'A catalogue site for a stone dealer in Kutch: every granite, marble and sandstone gets its own page, and every page ends in a WhatsApp message asking for today’s rate.',
            'challenge' => 'Shyam Granite has sold granite, marble, Kota stone and sandstone from its showroom in Adipur since 2005, and cuts, polishes and moulds it at its own workshop in GIDC. Stone rates change with stock, thickness, finish and slab size, so the business doesn’t publish prices: customers ask. The site had to cover a large and very specific range, help homeowners who can’t tell a Black Galaxy from a Tan Brown choose with confidence, and send every visitor to a WhatsApp conversation or the showroom.',
            'approach' => "We organised the range the way customers shop for it. A mega menu lists every variety by family: South Indian, Rajasthan and engineered granite, Italian and Indian marble, Kota stone, sandstone and Shilp Kala carved work. \"Shop by use\" pages start from the space instead: kitchen, flooring, pooja and home, elevation and commercial. Each stone has its own page with its origin, finishes, best uses, similar colours and common questions, and family pages compare the options in a table.\n\nThe design stays quiet so the stone can lead: Cormorant Garamond and Manrope on an off-white page, a forest green for actions and a gold for small labels. With no prices to compare, every page ends in the same action, WhatsApp for today’s rate, and on mobile a Call, WhatsApp and Directions bar stays on screen. Pages for six towns across Kutch point people to the showroom and the workshop, with a Filament admin behind the site.",
            'outcome' => 'Shyam Granite now has a page for every stone it sells and every town it supplies, each one ending in a WhatsApp message asking for today’s rate.',
            'metrics' => [
                ['value' => '97', 'label' => 'pages covering each stone, use, service and town'],
                ['value' => '6', 'label' => 'town pages, from Gandhidham and Adipur to Bhuj and Mandvi'],
                ['value' => '1 tap', 'label' => 'to WhatsApp for today’s rate, from a bar that stays on screen on mobile'],
            ],
            'deliverables' => ['Art direction', 'UI design', 'Catalogue structure', 'Front-end development', 'Back-end development', 'Admin panel'],
            'tech_stack' => ['Laravel', 'Filament', 'Livewire', 'Tailwind CSS', 'GSAP', 'Vite'],
            'cover_image' => $this->media('cover.webp'),
            'gallery' => [$this->media('mobile-menu-contact.webp'), $this->media('mobile-guides.webp')],
            'content' => $this->story(),
            'is_featured' => false,
            'meta_title' => 'Shyam Granite - Stone Catalogue Website | The Ordinary Agency',
            'meta_description' => 'A catalogue website for a granite and marble dealer in Kutch: a page for every stone, shop-by-use guides and one WhatsApp action for today’s rate.',
        ]);

        $project->published_at ??= now();
        $project->save();
    }

    /**
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private function story(): array
    {
        return [
            ['type' => 'video', 'data' => [
                'video' => $this->media('desktop-scroll.mp4'),
                'poster' => $this->media('desktop-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'wide',
                'caption' => 'Desktop scroll-through of the live site: the range, the workshop, shop by use, popular colours and the showroom.',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-hero.webp'),
                'alt' => 'The Shyam Granite homepage on desktop, with the headline Granite, marble and stone, cut to your size and a WhatsApp for today’s rate button',
                'caption' => 'Hero: one promise and one action.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Organised the way people shop for stone\n\nSome customers arrive knowing the stone they want; others only know the room they’re building. The mega menu lists every variety by family, and “Shop by use” starts from the space instead: kitchen, flooring, pooja and home, elevation and outdoor, commercial."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-menu.webp'),
                'alt' => 'The Granite mega menu listing South Indian, Rajasthan and engineered granite varieties',
                'caption' => 'The mega menu: every variety, grouped by family.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-use.webp'),
                'alt' => 'The Shop by use section with cards for kitchen, flooring, pooja and home, elevation and outdoor and commercial',
                'caption' => 'Shop by use: start from the space.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## A page for every stone\n\nEach variety has its own page: what it is, where it comes from, the finishes it takes, where it works best, similar colours and the questions customers ask about it. Family pages set the options side by side, and Shilp Kala gets its own section for mandirs, murtis, name plates and other carved work."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-stone.webp'),
                'alt' => 'The Black Galaxy granite page with a slab image and a table of material, origin, colour, finishes and sizes',
                'caption' => 'A stone page: the facts a buyer asks about, in one table.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-granite.webp'),
                'alt' => 'The granite page showing the South Indian granite family as a row of colour swatches',
                'caption' => 'Granite, grouped into three families.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-granite-table.webp'),
                'alt' => 'A Granite at a glance table comparing South Indian, Rajasthan and engineered granite by colours and typical uses',
                'caption' => 'The families compared at a glance.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-shilp-kala.webp'),
                'alt' => 'The Shilp Kala page introducing marble and stone art in Kutch',
                'caption' => 'Shilp Kala: carved and engraved stone craft.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## From slab to finished piece\n\nShyam Granite cuts, polishes and moulds stone at its own workshop, so the site explains the decisions that come after choosing a colour: finish, edge profile, sink and hob cut-outs. It’s clear about what isn’t included, too: the finished pieces go to the customer’s own fitter."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-workshop.webp'),
                'alt' => 'The workshop section listing granite cutting, polishing and moulding',
                'caption' => 'Cutting, polishing and moulding at the workshop.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-kitchen.webp'),
                'alt' => 'The Decisions to make section of the kitchen page: colour and pattern, finish, edge, and sink and hob',
                'caption' => 'The kitchen guide walks through every decision.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Built around WhatsApp\n\nThere are no prices to compare, so every page ends in the same action: WhatsApp for today’s rate. On a phone, a Call, WhatsApp and Directions bar stays at the bottom of the screen the whole way down."]],
            ['type' => 'video', 'data' => [
                'video' => $this->media('mobile-scroll.mp4'),
                'poster' => $this->media('mobile-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'contained',
                'caption' => 'Mobile scroll-through, with the Call, WhatsApp and Directions bar.',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-contact.webp'),
                'alt' => 'The contact page enquiry form asking for name, phone, the stone of interest and the customer’s town',
                'caption' => 'The enquiry form asks for the stone and the town, so the reply can include a rate.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('type-and-colour.webp'),
                'alt' => 'Type and colour: Cormorant Garamond for display and Manrope for text, with an off-white page, mint, forest green, deep forest and gold',
                'caption' => 'Cormorant Garamond and Manrope, forest green for actions and gold for labels.',
                'width' => 'wide',
            ]],
        ];
    }

    /** Copy a bundled media file onto the public disk (always refreshed) and return its disk path. */
    private function media(string $file): string
    {
        $path = self::MEDIA_DIRECTORY.'/'.$file;

        Storage::disk('public')->put($path, file_get_contents(database_path(self::MEDIA_SOURCE.'/'.$file)));

        return $path;
    }
}
