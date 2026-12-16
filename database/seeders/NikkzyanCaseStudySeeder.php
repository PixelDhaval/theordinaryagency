<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The Nikkzyan website case study (https://nikkzyan.theordinaryagency.com), with device mockups and scroll-through
 * videos captured from the live site. Safe to run in production and to re-run: it updates the `nikkzyan` project in
 * place and refreshes its media, keeping the original publish date.
 *
 *     php artisan db:seed --class=NikkzyanCaseStudySeeder --force
 *
 * Copy only states what is visible on the live site. Add real results and a client testimonial from /admin once
 * the client has shared them.
 */
class NikkzyanCaseStudySeeder extends Seeder
{
    public const SLUG = 'nikkzyan';

    private const MEDIA_SOURCE = 'seeders/media/nikkzyan';

    private const MEDIA_DIRECTORY = 'projects/nikkzyan';

    public function run(): void
    {
        $project = Project::firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Nikkzyan',
            'client' => 'Nikkzyan',
            'industry' => 'Film & Video Production',
            'discipline' => 'Website Development',
            'services' => ['Website Development', 'CMS Website Development'],
            'year' => 2026,
            'website_url' => 'https://nikkzyan.theordinaryagency.com',
            'summary' => 'A reel-first portfolio for a videographer and editor: the showreel plays inside the name, the work scrolls like a montage and every reel opens in place.',
            'challenge' => 'Nikkzyan shoots and edits weddings, events, brand films and social reels single-handedly, and the work lived in an Instagram feed. The site had to feel like the films themselves - dark, loud and fast - and turn someone watching a reel into a booking without leaving the page.',
            'approach' => "We designed a single page around motion. The hero plays the showreel inside the letters of the name, with separate desktop and mobile cuts so phones get footage framed for them, behind a preloader that counts the reels in.\n\nA five-part “cut list” sets out the kinds of work, a pinned montage scrolls through it, and a “Made for the scroll” rail of vertical reels opens each one in a full-screen player with sound. Reels are managed in a Filament admin, so new work goes live without a developer. Scroll animation runs on GSAP ScrollTrigger.",
            'outcome' => 'Nikkzyan now has one link to send every client: the showreel, the full reel library and a one-tap WhatsApp booking, all managed from an admin panel.',
            'metrics' => [
                ['value' => '13', 'label' => 'vertical reels, each playable in place'],
                ['value' => '5', 'label' => 'kinds of work in the cut list'],
                ['value' => '1 tap', 'label' => 'from anywhere on the site to a WhatsApp booking'],
            ],
            'deliverables' => ['Art direction', 'UI design', 'Motion design', 'Front-end development', 'Back-end development', 'Admin panel', 'Video optimisation'],
            'tech_stack' => ['Laravel', 'Filament', 'Livewire', 'Tailwind CSS', 'GSAP', 'Vite'],
            'cover_image' => $this->media('cover.webp'),
            'gallery' => [$this->media('mobile-about-contact.webp'), $this->media('mobile-preloader-hero.webp')],
            'content' => $this->story(),
            'is_featured' => true,
            'meta_title' => 'Nikkzyan - Videographer Portfolio Website | The Ordinary Agency',
            'meta_description' => 'A reel-first website for a videographer: showreel inside the type, a scroll-driven montage and reels that play in place. Built on Laravel and Filament.',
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
                'caption' => 'Desktop scroll-through of the live site: the preloader, the showreel inside the name, the cut list, the montage and the reel rail.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The showreel, inside the name\n\nThe first thing a visitor sees is the work itself. The name is set huge in Anton and filled with the showreel, then opens up into full-bleed footage as you scroll. A preloader counts the reels in before the page begins."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-hero.webp'),
                'alt' => 'The Nikkzyan homepage on desktop, with the showreel playing inside the letters of the name',
                'caption' => 'Hero: the showreel plays inside the type.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-cut-list.webp'),
                'alt' => 'The cut list section listing professional, events, pre-wedding and social work in outlined type',
                'caption' => 'The cut list: each kind of work in one line.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Built for the phone it’s watched on\n\nMost visitors arrive from a reel on their phone, so mobile isn’t a squeezed desktop. The hero loads its own vertical cut, the montage reflows into a grid, and the booking button stays one tap away."]],
            ['type' => 'video', 'data' => [
                'video' => $this->media('mobile-scroll.mp4'),
                'poster' => $this->media('mobile-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'contained',
                'caption' => 'Mobile scroll-through of the live site.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Every reel, playable in place\n\nThe “Made for the scroll” rail shows each vertical edit with its client and runtime. Tapping one opens a full-screen player with sound and next and previous controls, so visitors can binge the work without leaving for Instagram. New reels are added from the admin panel and appear here automatically."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-reels.webp'),
                'alt' => 'The Made for the scroll section showing a rail of vertical reels with captions and runtimes',
                'caption' => 'Made for the scroll: the reel library, managed from the admin.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-viewer.webp'),
                'alt' => 'A reel open in the full-screen player with its caption, client and previous, next and close controls',
                'caption' => 'The in-page player, with sound, captions and next and previous controls.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('type-and-colour.webp'),
                'alt' => 'Type and colour: Anton for display, DM Sans for text, on a pine-black background with bone text and an acid yellow-green accent',
                'caption' => 'Anton for display, DM Sans for text, and one acid accent on a pine-black ground.',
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
