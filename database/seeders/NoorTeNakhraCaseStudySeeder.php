<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * The Noor Te Nakhra Shopify store case study (https://noortenakhra.in), with device mockups and scroll-through
 * videos captured from the live store. Safe to run in production and to re-run: it updates the `noor-te-nakhra`
 * project in place and refreshes its media, keeping the original publish date.
 *
 *     php artisan db:seed --class=NoorTeNakhraCaseStudySeeder --force
 *
 * Copy only states what is visible on the live store. Add real results and a client testimonial from /admin once
 * the client has shared them.
 */
class NoorTeNakhraCaseStudySeeder extends Seeder
{
    public const SLUG = 'noor-te-nakhra';

    private const MEDIA_SOURCE = 'seeders/media/noor-te-nakhra';

    private const MEDIA_DIRECTORY = 'projects/noor-te-nakhra';

    public function run(): void
    {
        $project = Project::firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Noor Te Nakhra',
            'client' => 'Noor Te Nakhra',
            'industry' => 'Fashion & Apparel',
            'discipline' => 'E-commerce Development',
            'services' => ['E-commerce Development', 'Website Development'],
            'year' => 2026,
            'website_url' => 'https://noortenakhra.in',
            'summary' => 'A custom Shopify store for handworked heritage suits from Kutch: the photography leads, the craft is explained, and a consultation can be booked and paid for through checkout.',
            'challenge' => 'Noor Te Nakhra makes suits in zardozi, dabka and zari handwork, from bridal trousseau pieces to unstitched fabric for your own tailor. Every piece is a considered purchase, and the colour, the fabric and the handwork all need explaining before someone buys online. The store had to carry the warmth of the label’s photography, make the craft easy to understand, and give buyers who weren’t sure a way to talk to someone first.',
            'approach' => "We built a custom Shopify theme rather than adapting a store template. The palette comes from the clothes: a near-black wine ground, ivory text and antique gold, with Cormorant Garamond for headlines, Jost for text and an arch shape that frames the reels and craft cards.\n\nThe homepage leads with the trousseau, then lets the collection move. Four reels preview as you scroll, and each opens in a full-screen player with sound that links straight to its collection. A craft section explains dabka, zardozi and zari in a sentence each, with a link to a piece that uses it. Collection pages get their own lookbook, film and close-up sections, and every product can be added to the bag or enquired about on WhatsApp.\n\nFor buyers who want help first, the consultation page offers a free WhatsApp chat or a booked video or voice call. The call is booked as a ₹500 product: the customer’s answers about their occasion and preferred time travel with it through Shopify checkout, so the team has them before the call, and the amount is adjusted against the purchase.",
            'outcome' => 'Noor Te Nakhra now sells its trousseau and unstitched collections across India from a store that looks like the label, explains its handwork and lets a hesitant buyer book a consultation as easily as a suit.',
            'metrics' => [
                ['value' => '4', 'label' => 'reels that open in a full-screen player and link to their collection'],
                ['value' => '2', 'label' => 'ways to get help choosing: a WhatsApp chat or a booked call'],
                ['value' => '₹500', 'label' => 'consultation booking, paid through checkout and adjusted against the purchase'],
            ],
            'deliverables' => ['Art direction', 'UI design', 'Custom Shopify theme', 'Collection and product templates', 'Consultation booking flow', 'WhatsApp enquiries', 'Front-end development'],
            'tech_stack' => ['Shopify', 'Liquid', 'JavaScript', 'CSS'],
            'cover_image' => $this->media('cover.webp'),
            'gallery' => [$this->media('mobile-story.webp'), $this->media('mobile-reel-consultation.webp')],
            'content' => $this->story(),
            'is_featured' => true,
            'meta_title' => 'Noor Te Nakhra - Shopify Store for Heritage Suits | The Ordinary Agency',
            'meta_description' => 'A custom Shopify theme for handworked heritage suits: reels that link to collections, the craft explained and a consultation booked through checkout.',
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
                'caption' => 'Desktop scroll-through of the live store: the trousseau, the reels, the craft, the unstitched edit and the founder’s note.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Led by the photography\n\nThe label’s shoots carry the brand, so the store gets out of their way. The hero is a single full-bleed photograph with the headline set in Cormorant Garamond and a gold italic accent, and the trousseau follows straight after as a four-up grid with prices and an enquire link on every piece."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-hero.webp'),
                'alt' => 'The Noor Te Nakhra homepage on desktop: a bride in red zardozi under fairy lights, with the headline Trousseau collection for modern royal brides',
                'caption' => 'Hero: the trousseau, in one photograph.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-trousseau.webp'),
                'alt' => 'A four-up grid of trousseau suits with names, prices and enquire links',
                'caption' => 'The trousseau grid, with prices and an enquire link on every piece.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The collection, in motion\n\nHandwork reads better moving. Four arch-framed reels preview silently as you scroll; tap one and it opens full-screen with sound, a caption and a button to the collection it shows, so watching turns straight into shopping."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-reels.webp'),
                'alt' => 'The collection in motion section with four arch-framed reels',
                'caption' => 'Four reels, framed in the arch that runs through the store.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-reel-viewer.webp'),
                'alt' => 'A reel open in the full-screen player, captioned The bride in red, with a Shop the trousseau button',
                'caption' => 'The full-screen player links each reel to its collection.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The handwork, explained\n\nThe price of a piece is in its handwork, so the store names it. The craft section explains dabka, zardozi and zari in one sentence each, with a close-up photograph and a link to a piece that uses it."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-craft.webp'),
                'alt' => 'The craft of elegance section with close-ups of dabka, zardozi and zari handwork in arch frames',
                'caption' => 'Dabka, zardozi and zari, each with a piece to see it on.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## Made for the phone\n\nOn a phone the reels and craft cards become swipeable rails, the reel player fills the screen, and the statement band swaps to a different photograph composed for a narrow screen."]],
            ['type' => 'video', 'data' => [
                'video' => $this->media('mobile-scroll.mp4'),
                'poster' => $this->media('mobile-scroll-poster.webp'),
                'playback' => 'loop',
                'width' => 'contained',
                'caption' => 'Mobile scroll-through of the live store.',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## From enquiry to booked call\n\nProduct pages offer three ways forward: add to bag, buy now or enquire on WhatsApp. Buyers who want help can book a consultation, sold as a ₹500 product so it runs through the same secure checkout, with their occasion, preferred time and call type attached to the order."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-product.webp'),
                'alt' => 'A product page for a maroon silk zardozi suit with sizes, add to bag, buy it now and enquire on WhatsApp',
                'caption' => 'Product page: buy, or ask first on WhatsApp.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-consultation.webp'),
                'alt' => 'The consultation page offering a free WhatsApp chat or a booked call for a ₹500 booking amount',
                'caption' => 'Two ways to get help: chat now, or book a call.',
                'width' => 'wide',
            ]],
            ['type' => 'markdown', 'data' => ['body' => "## The story behind the name\n\nThe Our Story page gives the founder’s note, a timeline from the first collection to the first exhibition, and a band that explains the name: Noor, the glow; Nakhra, the attitude."]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('desktop-story.webp'),
                'alt' => 'The What’s in a name band on a deep wine background explaining Noor, te and Nakhra',
                'caption' => 'What’s in a name, from the Our Story page.',
                'width' => 'wide',
            ]],
            ['type' => 'image', 'data' => [
                'image' => $this->media('type-and-colour.webp'),
                'alt' => 'Type and colour: Cormorant Garamond for display and Jost for text, on a near-black wine background with deep wine, ivory and antique gold',
                'caption' => 'Cormorant Garamond and Jost, on a wine-black ground with ivory and antique gold.',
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
