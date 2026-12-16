<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

/**
 * The studio's own products. Copy mirrors content/pages/products/*.md. Only owner-confirmed facts belong
 * here: features, pricing and launch status stay out until they are confirmed (see the italic placeholders
 * in those files).
 *
 * @phpstan-type Product array{
 *     slug: string, name: string, view: string|null, url: string|null, logo: string|null, thumbnail: string|null, category: string, application_category: string, meta_title: string,
 *     meta_description: string, summary: string, intro: string, graphic: array{word: string, nodes: list<string>},
 *     sections: list<array{title: string, paragraphs: list<string>}>, audience: string, enquiry: string,
 *     cta: string, related_services: list<string>
 * }
 */
class ProductCatalog
{
    /**
     * @return Collection<int, Fluent<string, mixed>>
     */
    public static function all(): Collection
    {
        return collect(self::products())->map(fn (array $product): Fluent => new Fluent($product));
    }

    /**
     * @return Fluent<string, mixed>|null
     */
    public static function find(string $slug): ?Fluent
    {
        return self::all()->firstWhere('slug', $slug);
    }

    /**
     * @return list<Product>
     */
    private static function products(): array
    {
        return [
            [
                'slug' => 'finzero',
                'name' => 'FinZero',
                'view' => 'products.finzero',
                'url' => 'https://finzero.theordinaryagency.com',
                'logo' => 'img/products/finzero/logo.svg',
                'thumbnail' => 'img/products/finzero/dashboard-dark.webp',
                'category' => 'GST billing & accounting software',
                'application_category' => 'FinanceApplication',
                'meta_title' => 'FinZero GST Billing & Accounting | The Ordinary Agency',
                'meta_description' => 'GST billing, accounting, inventory, banking, TDS and payroll for Indian businesses in one set of books. Try it free for 14 days, no card needed.',
                'summary' => 'GST billing, accounting, stock, banking, TDS and payroll for Indian businesses.',
                'intro' => 'Raise GST invoices, see who owes you, reconcile the bank and prepare GSTR-1 and 3B from the same books, with every number traceable to its voucher.',
                'graphic' => ['word' => 'FinZero', 'nodes' => ['Invoice', 'Books', 'Reconcile', 'File']],
                'sections' => [],
                'audience' => 'Indian businesses - retail, wholesale, manufacturing, services and logistics - and the accountants and CAs who work with them.',
                'enquiry' => 'Want help setting up FinZero or moving from Tally? Tell us about your business and we’ll get back to you.',
                'cta' => 'Start free trial',
                'related_services' => ['saas-development', 'erp-development', 'crm-development'],
            ],
            [
                'slug' => 'the-vow-theory',
                'name' => 'The Vow Theory',
                'view' => null,
                'url' => null,
                'logo' => null,
                'thumbnail' => null,
                'category' => 'Digital wedding invitations & websites',
                'application_category' => 'LifestyleApplication',
                'meta_title' => 'The Vow Theory | Digital Wedding Invitations & Websites',
                'meta_description' => 'The Vow Theory is a digital wedding invitation and wedding website builder by The Ordinary Agency. See what it is and ask us how to use it.',
                'summary' => 'Digital wedding invitations and wedding websites, designed with care.',
                'intro' => 'The Vow Theory is a digital wedding invitation and wedding website builder, designed and built by The Ordinary Agency. It gives couples an invitation and a wedding website to share with every guest, without hiring a developer.',
                'graphic' => ['word' => 'Vows', 'nodes' => ['Design', 'Invite', 'Share', 'Celebrate']],
                'sections' => [
                    [
                        'title' => 'Designed by a design-led studio',
                        'paragraphs' => [
                            'We design and build websites for businesses every day, and The Vow Theory applies the same standard to one of the most personal things people send online.',
                            'The care that goes into a brand’s website goes into the invitation: typography, layout, and pages that load quickly on any guest’s phone.',
                        ],
                    ],
                ],
                'audience' => 'Couples and families planning a wedding who want their invitation and wedding website to feel considered and personal, and easy for every guest to open.',
                'enquiry' => 'Planning a wedding? Tell us your date and what you have in mind, and we’ll show you how The Vow Theory can work for you.',
                'cta' => 'Ask about The Vow Theory',
                'related_services' => ['website-development', 'saas-development'],
            ],
        ];
    }
}
