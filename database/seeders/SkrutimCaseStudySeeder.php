<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The Skrutim Infra LLP website case study (https://skrutim.com), with device mockups and scroll-through videos
 * captured from the live site. Safe to run in production and to re-run: it updates the `skrutim` project in place
 * and refreshes its media, keeping the original publish date.
 *
 *     php artisan db:seed --class=SkrutimCaseStudySeeder --force
 *
 * Copy only states what is visible on the live site. Add real results and a client testimonial from /admin once
 * the client has shared them.
 */
class SkrutimCaseStudySeeder extends Seeder
{
    public const SLUG = 'skrutim';

    private const MEDIA_SOURCE = 'seeders/media/skrutim';

    private const MEDIA_DIRECTORY = 'projects/skrutim';

    public function run(): void
    {
        $project = Project::firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Skrutim',
            'client' => 'Skrutim Infra LLP',
            'industry' => 'Construction',
            'discipline' => 'Website Development',
            'services' => ['Website Development', 'CMS Website Development'],
            'year' => 2026,
            'website_url' => 'https://skrutim.com',
            'summary' => 'A website for a high-rise construction company in Ahmedabad that lets the record do the selling: the company film up front, and a page for every ongoing and completed project.',
            'challenge' => 'Skrutim Infra LLP builds the structural core and shell of residential and commercial high-rises. It began in 2009 as R.K. Construction, became Rigid Construction in 2015 and took its current name in 2024, so a new name had to carry fifteen years of work. Developers choosing a contractor want proof: which towers, how tall, how many square feet, and for whom. The site had to present that record clearly, turn it into consultation requests and support hiring.',
            'approach' => "We put the record first. The home page opens on the company film inside the hero, then sets out the figures in one panel (established 2009, 55+ completed and 25+ ongoing projects, ISO 9001 and ISO 45001) with the three company names shown as one continuous track record. A strip of developer and partner logos follows.\n\nEvery project has its own page with quick facts, an overview, specifications and an enquiry prompt, and the ongoing and completed lists can be searched by name or location, filtered by type and sorted. Service pages link to the projects behind them, and the About page introduces the leadership. Careers has its own application form with a CV upload, the contact form asks for the type of enquiry, and projects are published from a Filament admin. Sora headlines and Instrument Sans text sit on a deep indigo, with orange reserved for every action.",
            'outcome' => 'Skrutim Infra now has one link to send developers: the company film, the full project record and a consultation form, with every new project published from the admin.',
            'metrics' => [
                ['value' => '61', 'label' => 'project pages, 19 ongoing and 42 completed, each with quick facts and specifications'],
                ['value' => '3', 'label' => 'company names since 2009, presented as one continuous track record'],
                ['value' => '3', 'label' => 'service lines, each linked to the projects behind it'],
            ],
            'deliverables' => ['Art direction', 'UI design', 'Front-end development', 'Back-end development', 'Admin panel', 'Project portfolio system'],
            'tech_stack' => ['Laravel', 'Filament', 'Livewire', 'Tailwind CSS', 'Vite'],
            'cover_image' => $this->media('cover.webp'),
            'gallery' => [$this->media('mobile-menu-contact.webp'), $this->media('mobile-about-careers.webp')],
            'content' => $this->story(),
            'is_featured' => false,
            'meta_title' => 'Skrutim Infra - Construction Company Website | The Ordinary Agency',
            'meta_description' => 'A website for a high-rise construction company in Ahmedabad: the company film up front, a searchable record of 61 projects and a consultation form, run from Filament.',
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
                'caption' => 'Desktop scroll-through of the live site: the company film, the track record, the services and the ongoing and completed projects.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The record, up front\n\nFor a contractor, the work is the argument. The hero plays the company film, the figures sit together in one panel, and the company’s three names, from R.K. Construction to Rigid Construction to Skrutim Infra LLP, read as one continuous track record rather than three separate firms."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-hero.webp'),
                'alt' => 'The Skrutim homepage on desktop, with the headline Skrutim Infra LLP, High-Rise Construction Company in India, above the company film',
                'caption' => 'Hero: the company film, under the name.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-film.webp'),
                'alt' => 'The company film showing cranes over a construction site, with the introduction and consultation buttons below',
                'caption' => 'The film, the introduction and two clear next steps.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-experience.webp'),
                'alt' => 'The Built on Experience You Can Verify section with the figures established 2009, 55+ completed projects, 25+ ongoing projects and ISO certification',
                'caption' => 'Built on experience you can verify.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## A page for every project\n\nEach of the 61 projects has its own page: quick facts, an overview, specifications and an “Enquire about” prompt named after the project. The ongoing and completed lists can be searched by name or location, filtered by type and sorted, and the home page leads with three of each."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-ongoing.webp'),
                'alt' => 'Three ongoing project cards for Grand Awaas, Vertical Vue and Skyzenia with location, start date and scope of work',
                'caption' => 'Ongoing projects, with the scope of work on every card.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-completed.webp'),
                'alt' => 'Three completed project cards for Harmony Harikesh, Times 104 and Super Shaligram',
                'caption' => 'Completed projects, each with its developer and size.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-project-filters.webp'),
                'alt' => 'The ongoing projects list with search, type and sort filters above a grid of project cards',
                'caption' => 'Search by name or location, filter by type, sort by date.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-project.webp'),
                'alt' => 'The Skyzenia project page with a rendering of the 41-storey tower',
                'caption' => 'A project page: Skyzenia, a 41-storey residential tower.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('mobile-record.webp'),
                'alt' => 'Two phones showing the track record section and the searchable ongoing projects list',
                'caption' => 'The record and the project search on mobile.',
                'width' => 'contained',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## On a phone\n\nOn mobile the film, the figures and the project cards stack into one column, and the menu opens into a full-screen panel with the phone number and the consultation button always at the bottom."]],
            ['type' => 'video', 'data' => [
                'video' => $this->media('mobile-scroll.mp4'),
                'poster' => $this->media('mobile-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'contained',
                'caption' => 'Mobile scroll-through of the live site.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## People, hiring and enquiries\n\nThe About page introduces the leadership behind the record. Careers has its own page and application form with a CV upload, and the contact form asks what the enquiry is about."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-leadership.webp'),
                'alt' => 'The Leadership section of the About page with portraits and biographies',
                'caption' => 'Leadership, on the About page.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-careers.webp'),
                'alt' => 'The Careers page hero with a photograph of the team on site',
                'caption' => 'Careers, with its own application form.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-contact.webp'),
                'alt' => 'The Send an Enquiry form asking for name, phone, email, enquiry type and message',
                'caption' => 'The enquiry form asks what the enquiry is about.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('type-and-colour.webp'),
                'alt' => 'Type and colour: Sora for display and Instrument Sans for text, with indigo, navy, orange, indigo tint and ink',
                'caption' => 'Sora and Instrument Sans, deep indigo and one orange for action.',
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
