<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Adds the bundled journal articles (Nov 2026–Jan 2027) that aren't in the database yet, each with its own publish date.
 * Articles with a future date are scheduled: the published() scope keeps them off the site until that moment.
 * Article bodies live in database/seeders/journal/{slug}.md. Posts that already exist keep their content, so edits
 * made in /admin survive. Articles are credited to the first admin user, and a re-run credits any that have no author
 * yet (e.g. when the admin was created after the first run). Cover photos bundled in database/seeders/media/journal/
 * ({slug}.webp, black-and-white crops of Pexels-licensed photos) are copied to the public disk, and a re-run adds a cover
 * to any article that doesn't have one yet. Diagrams inside articles are static files in public/img/journal/.
 * Safe to run in production and to re-run:
 *
 *     php artisan db:seed --class=JournalSeeder --force
 */
class JournalSeeder extends Seeder
{
    /**
     * Publish times are 10:00 IST (04:30 UTC) on each Monday.
     *
     * @var array<string, array{title: string, category: string, published_at: string, excerpt: string, meta_title: string, meta_description: string}>
     */
    public const POSTS = [
        'how-to-choose-a-cms-for-a-business-website' => [
            'title' => 'WordPress, custom admin or headless: how to choose a CMS for your business website',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-11-02 04:30:00',
            'excerpt' => 'Three kinds of CMS, what each is good at, and the five questions that decide which one fits how your team publishes.',
            'meta_title' => 'How to Choose a CMS: WordPress, Custom or Headless',
            'meta_description' => 'WordPress, a custom Laravel admin or a headless CMS? What each is good at, what it costs to run, and five questions that decide which fits your business.',
        ],
        'website-redesign-seo-migration-checklist' => [
            'title' => 'Redesigning your website without losing Google rankings: a migration checklist',
            'category' => 'Growth',
            'published_at' => '2026-11-09 04:30:00',
            'excerpt' => 'Rankings after a redesign depend on what happens to your URLs and content. The checklist to follow before, during and after launch.',
            'meta_title' => 'Website Redesign SEO Checklist: Keep Your Rankings',
            'meta_description' => 'A redesign doesn’t have to cost you search traffic. Map every URL, keep what ranks, set 301 redirects and check Search Console after launch.',
        ],
        'shopify-vs-woocommerce-vs-custom-india' => [
            'title' => 'Shopify, WooCommerce or custom: choosing an e-commerce platform for an Indian brand',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-11-16 04:30:00',
            'excerpt' => 'What each platform is good at, what it costs to run, and how Indian payments, GST and WhatsApp change the decision.',
            'meta_title' => 'Shopify vs WooCommerce vs Custom for Indian Brands',
            'meta_description' => 'Shopify, WooCommerce or a custom store? What each is good at, what it costs to run, and how UPI, COD, GST and WhatsApp change the choice in India.',
        ],
        'custom-crm-vs-zoho-hubspot' => [
            'title' => 'Custom CRM or Zoho and HubSpot? An honest decision guide',
            'category' => 'Business Software',
            'published_at' => '2026-11-23 04:30:00',
            'excerpt' => 'An off-the-shelf CRM is often the right first step. The signs it’s time to build your own, and what to answer before you do.',
            'meta_title' => 'Custom CRM vs Zoho or HubSpot: An Honest Guide',
            'meta_description' => 'Build a custom CRM or stay on Zoho or HubSpot? The signs you’ve outgrown an off-the-shelf tool, what custom costs to run, and where to start.',
        ],
        'website-content-checklist' => [
            'title' => 'What to prepare before your website project starts: a content checklist',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-11-30 04:30:00',
            'excerpt' => 'Content, not code, decides how fast a website goes live. What to gather before the first meeting, and what can wait.',
            'meta_title' => 'Website Content Checklist: What to Prepare First',
            'meta_description' => 'Content decides how fast a website goes live. The text, photos, product details, logins and decisions to gather before your website project starts.',
        ],
        'construction-company-website-lessons' => [
            'title' => 'Let the record sell: what we learned building a website for a construction company',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-12-07 04:30:00',
            'excerpt' => 'Developers choosing a contractor want proof. Six lessons from turning Skrutim Infra’s project record into a website that does the selling.',
            'meta_title' => 'Construction Company Website: Lessons From Skrutim',
            'meta_description' => 'How we built Skrutim Infra’s website around its record: a company film, 61 project pages with specs, one history across three names, and clear enquiries.',
        ],
        'b2b-website-enquiries-whatsapp-call-or-form' => [
            'title' => 'WhatsApp, call or form? How to design enquiries on a B2B website',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-12-14 04:30:00',
            'excerpt' => 'The right enquiry route depends on what a buyer needs to ask. Four websites we built, four different answers.',
            'meta_title' => 'B2B Website Enquiries: WhatsApp, Call or Form?',
            'meta_description' => 'Should your website lead with WhatsApp, calls or an enquiry form? How four sites we built answer it, and how to design enquiries that bring usable leads.',
        ],
        'manufacturing-company-website-checklist' => [
            'title' => 'What a manufacturing company website needs: a 12-point checklist',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-12-21 04:30:00',
            'excerpt' => 'Buyers check a manufacturer’s website before they call. Twelve things it needs to answer their questions, and which ones to fix first.',
            'meta_title' => 'Manufacturing Company Website: 12-Point Checklist',
            'meta_description' => 'What a manufacturer’s website needs: a catalogue with a page per product, spec tables, datasheets, certifications, capacity and an enquiry on every page.',
        ],
        'indiamart-vs-own-website' => [
            'title' => 'IndiaMART listing or your own website? What each one does for a manufacturer',
            'category' => 'Websites & Commerce',
            'published_at' => '2026-12-28 04:30:00',
            'excerpt' => 'Keep the listing. What a marketplace does well, where it falls short, and how your own website turns interest into orders.',
            'meta_title' => 'IndiaMART vs Your Own Website: What Manufacturers Need',
            'meta_description' => 'Should a manufacturer rely on IndiaMART or build its own website? What each does well, where listings fall short, and how to make the two work together.',
        ],
        'export-website-checklist-gujarat' => [
            'title' => 'Selling to buyers abroad: a website checklist for Gujarat exporters',
            'category' => 'Websites & Commerce',
            'published_at' => '2027-01-04 04:30:00',
            'excerpt' => 'What export buyers look for on a manufacturer’s website: specs, MOQs, lead times, Incoterms, certifications and an easy way to reach you.',
            'meta_title' => 'Export Website Checklist for Gujarat Manufacturers',
            'meta_description' => 'What buyers abroad check on an exporter’s website: clear specs, MOQs, lead times, Incoterms, certificates, capacity and contact details that work abroad.',
        ],
        'manufacturing-website-cost-india' => [
            'title' => 'How much does a manufacturing company website cost in India?',
            'category' => 'Websites & Commerce',
            'published_at' => '2027-01-11 04:30:00',
            'excerpt' => 'What drives the build cost, what you’ll pay to run the site each year, and eight questions that make agency quotes comparable.',
            'meta_title' => 'Manufacturing Website Cost in India: What Drives It',
            'meta_description' => 'What decides the cost of a manufacturing website in India: products, languages, content and extras, plus yearly running costs and how to compare quotes.',
        ],
        'product-catalogue-website-structure' => [
            'title' => 'How to structure a product catalogue website: categories, specs and datasheets',
            'category' => 'Websites & Commerce',
            'published_at' => '2027-01-18 04:30:00',
            'excerpt' => 'Categories, product templates, spec fields, application pages and URLs: how to organise a catalogue so buyers find the right product fast.',
            'meta_title' => 'How to Structure a Product Catalogue Website',
            'meta_description' => 'Organise a product catalogue website the way buyers search: shallow categories, one template per product, consistent spec fields, datasheets and use pages.',
        ],
        'who-updates-your-website-cms-for-manufacturers' => [
            'title' => 'Who updates your website? Why manufacturers need a CMS they can run',
            'category' => 'Websites & Commerce',
            'published_at' => '2027-01-25 04:30:00',
            'excerpt' => 'New products, revised specs, renewed certificates: why your own team should publish them, and a simple monthly routine to keep the site current.',
            'meta_title' => 'Who Updates Your Website? A CMS for Manufacturers',
            'meta_description' => 'Why a manufacturer’s own team should update its website, what a CMS built around your catalogue lets them do, and a monthly routine to keep it current.',
        ],
    ];

    public function run(): void
    {
        $authorId = User::orderBy('id')->value('id');

        foreach (self::POSTS as $slug => $post) {
            $existing = Post::where('slug', $slug)->first();

            if ($existing) {
                if ($existing->user_id === null && $authorId !== null) {
                    $existing->user_id = $authorId;
                }

                if ($existing->cover_image === null) {
                    $existing->cover_image = $this->cover($slug);
                }

                $existing->save();

                $this->command?->line("  Skipping {$slug}: already added.");

                continue;
            }

            Post::create([
                'category_id' => Category::firstOrCreate(['name' => $post['category']])->id,
                'user_id' => $authorId,
                'cover_image' => $this->cover($slug),
                'title' => $post['title'],
                'slug' => $slug,
                'excerpt' => $post['excerpt'],
                'body' => File::get(database_path("seeders/journal/{$slug}.md")),
                'published_at' => $post['published_at'],
                'meta_title' => $post['meta_title'],
                'meta_description' => $post['meta_description'],
            ]);

            $this->command?->info("  Added {$slug}");
        }
    }

    /** Copies the article's bundled cover photo to the public disk and returns its path, or null if it has none. */
    private function cover(string $slug): ?string
    {
        $source = database_path("seeders/media/journal/{$slug}.webp");

        if (! File::exists($source)) {
            return null;
        }

        $path = "posts/{$slug}.webp";
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }
}
