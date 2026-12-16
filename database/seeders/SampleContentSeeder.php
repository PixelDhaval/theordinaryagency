<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Fictional work and journal entries for local development. Never run this in production.
 * Images are copied onto the public disk so records look exactly like admin uploads.
 */
class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProjects();
        $this->seedPosts();
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'title' => 'Morning Ritual', 'slug' => 'morning-ritual', 'client' => 'Halden Coffee Co.',
                'industry' => 'Food & Beverage', 'location' => 'Bengaluru, India', 'duration' => '9 weeks', 'website_url' => 'https://example.com',
                'discipline' => 'E-commerce Development', 'services' => ['E-commerce Development', 'SEO'], 'year' => 2026,
                'summary' => 'A Shopify store for a specialty roaster, built around subscriptions and fast checkout.',
                'challenge' => 'Halden sold through marketplaces and Instagram DMs. Repeat customers had no way to subscribe, and every order was re-typed into a spreadsheet.',
                'approach' => "We moved the catalogue to Shopify, designed a product page around origin and roast notes, and set up subscriptions with UPI and card payments.\n\nOrders now sync to their inventory sheet automatically, and every product page ships with structured data.",
                'outcome' => 'Halden now takes most repeat orders through its own store instead of marketplaces, and the team no longer re-types orders.',
                'metrics' => [['value' => '41%', 'label' => 'of orders now on subscription'], ['value' => '1.4s', 'label' => 'mobile load time']],
                'deliverables' => ['Shopify theme', 'Subscription setup', 'Payment integration', 'Technical SEO'],
                'tech_stack' => ['Shopify', 'Razorpay', 'Klaviyo'],
                'testimonial_quote' => 'Our regulars finally have a reason to buy from us directly, and we stopped copying orders into a spreadsheet.',
                'testimonial_author' => 'Anika Rao', 'testimonial_role' => 'Founder, Halden Coffee Co.',
                'cover' => 'img/sample/work-halden.webp', 'gallery' => ['img/home/philosophy.webp', 'img/home/process.webp'],
                'is_featured' => true,
                'body' => "## Designing the product page\n\nOne typeface, one colour per origin, and tasting notes first. Every product shares a template, so new origins go live without a developer.",
            ],
            [
                'title' => 'Quiet Objects', 'slug' => 'quiet-objects', 'client' => 'Fold Studio',
                'industry' => 'Retail', 'location' => 'Mumbai, India', 'duration' => '6 weeks',
                'discipline' => 'Website Development', 'services' => ['Website Development', 'CMS Website Development'], 'year' => 2026,
                'summary' => 'A fast, editable brand site for an everyday-carry label.',
                'challenge' => 'The old site was a template the team could not update without help, and it loaded slowly on mobile.',
                'approach' => 'We built a server-rendered Laravel site with a Filament admin so the team can publish launches and journal posts themselves.',
                'outcome' => 'Launch pages now go live the same day, edited by the in-house team.',
                'metrics' => [['value' => '3×', 'label' => 'faster largest contentful paint']],
                'deliverables' => ['UI design', 'Front-end development', 'Admin panel', 'Training & handover'],
                'tech_stack' => ['Laravel', 'Filament', 'Tailwind CSS', 'GSAP'],
                'cover' => 'img/sample/work-fold.webp', 'gallery' => ['img/sample/work-lens.webp'],
                'is_featured' => true,
                'body' => "## Built to be edited\n\nEvery page type has its own fields, previews and SEO controls, so nothing needs a developer.",
            ],
            [
                'title' => 'Into the Light', 'slug' => 'into-the-light', 'client' => 'Atrium Developments',
                'industry' => 'Real Estate', 'location' => 'Ahmedabad, India', 'duration' => '12 weeks',
                'discipline' => 'CRM Development', 'services' => ['CRM Development'], 'year' => 2025,
                'summary' => 'A custom CRM that follows every site-visit lead from enquiry to booking.',
                'challenge' => 'Leads arrived from portals, ads and walk-ins, and follow-ups lived in individual sales reps’ phones.',
                'approach' => 'We mapped the booking process with the sales team, then built a pipeline with site-visit scheduling, reminders and WhatsApp lead capture.',
                'outcome' => 'Every lead has an owner and a next step, and managers see the whole pipeline in one place.',
                'metrics' => [['value' => '100%', 'label' => 'of leads assigned within an hour'], ['value' => '0', 'label' => 'per-seat licence fees']],
                'deliverables' => ['Process mapping', 'Admin panel', 'API integration', 'Data migration'],
                'tech_stack' => ['Laravel', 'Filament', 'MySQL'],
                'cover' => 'img/sample/work-atrium.webp', 'gallery' => ['img/home/process.webp'],
                'is_featured' => false,
                'body' => "## Starting with the pipeline\n\nWe shipped leads and follow-ups first, then added site-visit scheduling once the team was using it daily.",
            ],
            [
                'title' => 'Parts & Pieces', 'slug' => 'parts-and-pieces', 'client' => 'Lens Supply',
                'industry' => 'Retail', 'duration' => '8 weeks',
                'discipline' => 'E-commerce Development', 'services' => ['E-commerce Development'], 'year' => 2025,
                'summary' => 'A storefront for a camera repair specialist, built around the parts.',
                'challenge' => 'A catalogue of thousands of parts was impossible to browse by camera model.',
                'approach' => 'We rebuilt navigation around how customers search - camera model first - and synced stock with the workshop.',
                'outcome' => 'Customers find the right part in a few taps instead of a phone call.',
                'deliverables' => ['UI design', 'Front-end development', 'Data migration'],
                'tech_stack' => ['WooCommerce', 'WordPress'],
                'cover' => 'img/sample/work-lens.webp', 'gallery' => ['img/home/hero-ring.webp'],
                'is_featured' => false,
                'body' => "## Search by camera\n\nModel-first navigation replaced a flat category list.",
            ],
        ];

        foreach ($projects as $index => $project) {
            Project::updateOrCreate(['slug' => $project['slug']], [
                ...collect($project)->except(['cover', 'gallery', 'body'])->all(),
                'content' => $this->contentFor($project),
                'cover_image' => $this->copyToDisk($project['cover'], 'projects'),
                'gallery' => collect($project['gallery'])->map(fn (string $path) => $this->copyToDisk($path, 'projects/gallery'))->all(),
                'sort_order' => $index,
                'published_at' => now()->subWeeks($index + 1),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $project
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private function contentFor(array $project): array
    {
        $blocks = [['type' => 'markdown', 'data' => ['body' => $project['body']]]];

        if ($project['slug'] !== 'into-the-light') {
            return $blocks;
        }

        // Demo of the media + custom HTML blocks: an image, then an isolated animated embed using an uploaded asset.
        $asset = $this->copyToDisk('img/home/pitch-deck.webp', 'projects/embeds');

        return [
            ...$blocks,
            ['type' => 'image', 'data' => [
                'image' => $this->copyToDisk('img/home/process.webp', 'projects/blocks'),
                'alt' => 'Escalators rising through a symmetrical modern station',
                'caption' => 'The narrative moves the way the building does - one level at a time.',
                'width' => 'wide',
            ]],
            ['type' => 'html', 'data' => [
                'mode' => 'isolated',
                'width' => 'wide',
                'height' => null,
                'assets' => [$asset],
                'asset_names' => [$asset => 'deck-cover.webp'],
                'html' => <<<'HTML'
                <section class="stats">
                  <img class="bg" src="[[asset:deck-cover.webp]]" alt="">
                  <div class="grid">
                    <div><span class="num" data-to="12">0</span><p>slides, start to finish</p></div>
                    <div><span class="num" data-to="3">0</span><p>figures investors asked about</p></div>
                    <div><span class="num" data-to="1">0</span><p>story they remembered</p></div>
                  </div>
                </section>
                HTML,
                'css' => <<<'CSS'
                .stats { position: relative; overflow: hidden; background: #0a0a0a; color: #f5f5f3; padding: 64px 32px; }
                .bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .25; }
                .grid { position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 32px; }
                .num { font-size: clamp(56px, 10vw, 120px); font-weight: 300; line-height: 1; display: block; }
                p { margin: 12px 0 0; opacity: .7; }
                CSS,
                'js' => <<<'JS'
                document.querySelectorAll('.num').forEach((el) => {
                  const target = Number(el.dataset.to);
                  const start = performance.now();
                  const tick = (now) => {
                    const t = Math.min((now - start) / 1400, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
                    if (t < 1) requestAnimationFrame(tick);
                  };
                  requestAnimationFrame(tick);
                });
                JS,
            ]],
        ];
    }

    private function seedPosts(): void
    {
        $posts = [
            [
                'title' => 'Why we start every brand with a single sentence', 'slug' => 'start-with-a-single-sentence',
                'category' => 'Branding & Identity', 'cover' => 'img/sample/journal-one-sentence.webp', 'published_at' => '2026-09-18',
                'excerpt' => 'Before logos or colour, we write down what the brand needs to say - in one line.',
                'body' => "Every identity we design starts the same way: one sentence that says what the brand is for.\n\n## Why one sentence\n\nIf it can't be said simply, it can't be designed simply. The sentence becomes the test every later decision has to pass.\n\n## What happens next\n\nOnly once the sentence holds up do we open a sketchbook.",
            ],
            [
                'title' => 'Designing packaging for the shelf, not the screen', 'slug' => 'packaging-for-the-shelf',
                'category' => 'Packaging', 'cover' => 'img/sample/journal-shelf.webp', 'published_at' => '2026-08-27',
                'excerpt' => 'A render can flatter anything. A shelf, three metres away, cannot.',
                'body' => "Renders are generous. Shelves are not.\n\n## Print it early\n\nWe print concepts at full size in week one and stand them next to competitors.\n\n## Design for distance\n\nIf the product can't be identified from three metres away, the detail on the back panel won't save it.",
            ],
            [
                'title' => 'The case for fewer concepts', 'slug' => 'the-case-for-fewer-concepts',
                'category' => 'Process & Craft', 'cover' => 'img/sample/journal-fewer-concepts.webp', 'published_at' => '2026-08-04',
                'excerpt' => 'Why we show a small number of strong directions instead of dozens of weak ones.',
                'body' => "More options feel generous, but they rarely help.\n\n## Fewer, stronger\n\nA small number of considered directions makes feedback focused instead of overwhelming.\n\n## The result\n\nDecisions get made faster, and the final work is sharper for it.",
            ],
        ];

        foreach ($posts as $post) {
            $category = Category::firstOrCreate(['name' => $post['category']]);

            Post::updateOrCreate(['slug' => $post['slug']], [
                'category_id' => $category->id,
                'title' => $post['title'],
                'excerpt' => $post['excerpt'],
                'body' => $post['body'],
                'cover_image' => $this->copyToDisk($post['cover'], 'posts'),
                'published_at' => Carbon::parse($post['published_at']),
            ]);
        }
    }

    /** Copies a bundled public image onto the public disk and returns its disk path. */
    private function copyToDisk(string $publicPath, string $directory): string
    {
        $diskPath = $directory.'/'.basename($publicPath);

        if (! Storage::disk('public')->exists($diskPath)) {
            Storage::disk('public')->put($diskPath, file_get_contents(public_path($publicPath)));
        }

        return $diskPath;
    }
}
