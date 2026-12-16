<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The Globelink Shipping and Logistics website case study (https://globelinksnl.com), with device mockups and
 * scroll-through videos captured from the live site. Safe to run in production and to re-run: it updates the
 * `globelink` project in place and refreshes its media, keeping the original publish date.
 *
 *     php artisan db:seed --class=GlobelinkCaseStudySeeder --force
 *
 * Copy only states what is visible on the live site. Add real results and a client testimonial from /admin once
 * the client has shared them.
 */
class GlobelinkCaseStudySeeder extends Seeder
{
    public const SLUG = 'globelink';

    private const MEDIA_SOURCE = 'seeders/media/globelink';

    private const MEDIA_DIRECTORY = 'projects/globelink';

    public function run(): void
    {
        $project = Project::firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Globelink',
            'client' => 'Globelink Shipping and Logistics',
            'industry' => 'Shipping & Logistics',
            'discipline' => 'Website Development',
            'services' => ['Website Development', 'CMS Website Development'],
            'year' => 2026,
            'website_url' => 'https://globelinksnl.com',
            'summary' => 'A line-drawn website for a port logistics company at Kandla and Mundra: a hero that draws the berth, a page for every service and port, and an enquiry form built around a quote.',
            'challenge' => 'Globelink Shipping and Logistics was founded in Gandhidham in 2025 by a team with decades of work at Kandla and Mundra. It offers customs clearance, container freight station work, shipping and freight forwarding, and its promise is that one team runs every stage. Cargo owners choosing a port partner want detail: which port suits the cargo, which documents are needed, how a job actually runs. The site had to look like an established operator from day one, explain each service and port properly, and turn that detail into quote requests.',
            'approach' => "We gave the brand a technical, blueprint look instead of stock photographs of ships. Everything is drawn in fine line art on a navy grid: the preloader's crane loads containers while the page counts to 100%, the hero draws a ship alongside a berth with a gantry crane working cargo, each service has its own illustration, and schematic maps place the ports around the Gandhidham office. Headlines are set in Syne and text in TT Firs Neue, with a single signal blue.\n\nThe home page is always dark; every other page follows the visitor's light or dark system setting. Service and port pages share one layout: an \"On this page\" contents rail, a quote card that stays in view, checklists, and FAQs. The Ports page compares Kandla and Mundra side by side in a table. Insights articles can be filtered by topic and are published from a Filament admin, and the enquiry form asks for the service, port, cargo and target date so a quote can start from the first message.",
            'outcome' => 'Globelink now has a site that explains its four services and six ports in the detail cargo owners look for, backed by a library of practical insights, with every page leading to one enquiry form that captures what a quote needs.',
            'metrics' => [
                ['value' => '6', 'label' => 'port pages, from Kandla and Mundra to Nava Sheva, Hazira and Chennai'],
                ['value' => '15', 'label' => 'practical insight articles, filterable by topic'],
                ['value' => '2', 'label' => 'themes, light and dark, following the visitor’s system setting'],
            ],
            'deliverables' => ['Art direction', 'UI design', 'Illustration', 'Motion design', 'Front-end development', 'Back-end development', 'Admin panel'],
            'tech_stack' => ['Laravel', 'Filament', 'Livewire', 'Tailwind CSS', 'GSAP', 'Vite'],
            'cover_image' => $this->media('cover.webp'),
            'gallery' => [$this->media('mobile-menu-contact.webp'), $this->media('mobile-faqs-insight.webp')],
            'content' => $this->story(),
            'is_featured' => true,
            'meta_title' => 'Globelink - Port Logistics Website | The Ordinary Agency',
            'meta_description' => 'A line-drawn website for a Kandla and Mundra port logistics company: a hero that draws itself, service and port pages, light and dark themes and a quote-ready enquiry form.',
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
                'caption' => 'Desktop scroll-through of the live site: the crane preloader, the hero drawing itself, the services, the port maps and the process.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Drawn, not photographed\n\nStock photographs of container ships make every logistics company look the same. Globelink's site is drawn instead: a crane loads containers while the page loads, then the hero sketches a ship alongside the berth, the crane working cargo and the floodlights over the yard. The same fine line runs through every illustration on the site."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-hero.webp'),
                'alt' => 'The Globelink homepage on desktop: a line drawing of a container ship at a berth with a gantry crane, under the headline Shipping and Logistics Company in Kandla and Mundra',
                'caption' => 'Hero: the berth, drawn in line.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-services.webp'),
                'alt' => 'Four service cards with line illustrations for customs clearance, container freight station, shipping and freight forwarding',
                'caption' => 'Four services, each with its own drawing.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-menu.webp'),
                'alt' => 'The services menu open, grouping customs and clearance and cargo movement, with a Get a Quote card',
                'caption' => 'The services menu groups the work by stage and keeps a quote one click away.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The detail cargo owners look for\n\nEach service and port has its own page, built on one layout: an \"On this page\" rail to jump between sections, checklists of the documents a shipment needs, FAQs, and a quote card that stays in view as you read. Schematic maps place every port in relation to the Gandhidham office, and the Ports page compares Kandla and Mundra side by side."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-ports.webp'),
                'alt' => 'The Ports we work section with a list of ports and schematic maps of India’s coast and the Gulf of Kutch',
                'caption' => 'Schematic maps place each port around the Gandhidham office.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-clearance.webp'),
                'alt' => 'The customs clearance page with an On this page contents rail, a quote card and numbered import clearance steps',
                'caption' => 'Service pages: contents rail, quote card and step-by-step detail.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-ports-compare.webp'),
                'alt' => 'A table comparing Kandla and Mundra ports by operator, setting, cargo, vessels and inland links',
                'caption' => 'Kandla and Mundra, compared at a glance.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Light and dark\n\nThe home page is always the night-time berth. Every other page follows the visitor's system setting, so the same layout reads as crisp light pages by day and navy pages by night, with the drawings recoloured to match."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-light-dark.webp'),
                'alt' => 'The Kandla port page shown twice, in the light theme and the dark theme',
                'caption' => 'The Kandla port page in both themes.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('mobile-dark-pages.webp'),
                'alt' => 'Two phones showing the Kandla port page and the customs documents checklist in the dark theme',
                'caption' => 'Dark theme on mobile: the Kandla page and the documents checklist.',
                'width' => 'contained',
            ]],
            ['type' => 'video', 'data' => [
                'video' => $this->media('mobile-scroll.mp4'),
                'poster' => $this->media('mobile-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'contained',
                'caption' => 'Mobile scroll-through of the live site.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Insights and enquiries\n\nAn Insights section answers the questions cargo owners ask before they call, from reading a proforma disbursement account to avoiding demurrage at Mundra, with topic filters and search. Every page leads to one enquiry form that asks for the service, port, cargo and target date, so the team can come back with a plan and a quote."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-insights.webp'),
                'alt' => 'The Insights page with topic filters, search and a featured article comparing Kandla and Mundra',
                'caption' => 'Insights, filterable by topic.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-contact.webp'),
                'alt' => 'The contact page with a schematic map of the Gandhidham office and the start of the enquiry form',
                'caption' => 'Contact: the office on the map, and an enquiry form built for quotes.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('type-and-colour.webp'),
                'alt' => 'Type and colour: Syne for display and TT Firs Neue for text, with navy, surface, mist and ink grounds and a signal blue accent',
                'caption' => 'Syne and TT Firs Neue, navy and mist grounds, and one signal blue.',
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
