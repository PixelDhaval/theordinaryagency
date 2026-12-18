<?php

use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use App\Support\ProductCatalog;
use App\Support\ServiceCatalog;

beforeEach(function () {
    $this->withoutVite();
});

test('static pages render with their meta title', function (string $route, string $title) {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('<title>'.e($title).'</title>', false);
})->with([
    'home' => ['home', 'Web & Software Development Company | The Ordinary Agency'],
    'about' => ['about', 'About Us | Web & Software Studio | The Ordinary Agency'],
    'services' => ['services', 'Web, Software & SEO Services | The Ordinary Agency'],
    'products' => ['products', 'Our Products: FinZero & The Vow Theory | The Ordinary Agency'],
    'work' => ['work', 'Our Work | Website, Software & SEO Case Studies'],
    'process' => ['process', 'Our Process | How We Build | The Ordinary Agency'],
    'journal' => ['journal', 'Blog | Web, Software & SEO Notes | The Ordinary Agency'],
    'contact' => ['contact', 'Contact Us | Book a Call | The Ordinary Agency'],
    'manufacturing industry' => ['industries.manufacturing', 'Websites for Manufacturers in Gujarat | The Ordinary Agency'],
    'ahmedabad location' => ['locations.ahmedabad', 'Website Development Company Ahmedabad | The Ordinary Agency'],
]);

test('every service page renders its own copy', function () {
    ServiceCatalog::all()->each(function ($service) {
        $this->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('<title>'.e($service->meta_title).'</title>', false)
            ->assertSee($service->intro);
    });
});

test('service pages list published work in that discipline', function () {
    $crm = Project::factory()->inDiscipline('CRM Development')->create();
    $erp = Project::factory()->inDiscipline('ERP Development')->create();

    $this->get(route('services.show', 'crm-development'))
        ->assertOk()
        ->assertSee($crm->title)
        ->assertDontSee($erp->title);
});

test('services are grouped into their segments on the hub and link to every service page', function () {
    $response = $this->get(route('services'))->assertOk();

    collect(ServiceCatalog::segments())->each(fn (array $segment) => $response->assertSee($segment['name']));
    ServiceCatalog::all()->each(fn ($service) => $response->assertSee(route('services.show', $service->slug)));
});

test('retired design service urls permanently redirect to the new structure', function (string $from, string $to) {
    $this->get($from)->assertMovedPermanently()->assertRedirect($to);
})->with([
    'branding' => ['/services/branding', '/services'],
    'packaging' => ['/services/packaging-design', '/services'],
    'ui/ux' => ['/services/ui-ux-design', '/services/website-development'],
]);

test('old journal urls permanently redirect to the blog and keep their filters', function (string $from, string $to) {
    $this->get($from)->assertMovedPermanently()->assertRedirect($to);
})->with([
    'index' => ['/journal', '/blog'],
    'article' => ['/journal/some-article', '/blog/some-article'],
    'filtered page' => ['/journal?category=seo&page=2', '/blog?category=seo&page=2'],
]);

test('every product page renders its copy and software schema', function () {
    ProductCatalog::all()->each(function ($product) {
        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('<title>'.e($product->meta_title).'</title>', false)
            ->assertSee($product->intro)
            ->assertSee('"@type":"SoftwareApplication"', false)
            ->assertSee(route('contact', ['service' => $product->name]), false);
    });
});

test('finzero has its own page with product screenshots and links to the live product', function () {
    $this->get(route('products.show', 'finzero'))
        ->assertOk()
        ->assertSee(asset('img/products/finzero/logo.svg'))
        ->assertSee(asset('img/products/finzero/dashboard-dark.webp'))
        ->assertSee('Switch from Tally')
        ->assertSee('href="https://finzero.theordinaryagency.com/app/register"', false)
        ->assertDontSee('₹799')
        ->assertDontSee('priceCurrency');

    $this->get(route('products.show', 'the-vow-theory'))
        ->assertOk()
        ->assertDontSee('img/products/finzero');
});

test('the products grid uses the finzero dashboard as its thumbnail', function () {
    $this->get(route('products'))
        ->assertOk()
        ->assertSee(asset('img/products/finzero/dashboard-dark.webp'));
});

test('unknown slugs return the custom 404 page', function (string $url) {
    $this->get($url)
        ->assertNotFound()
        ->assertSee('Nothing to see')
        ->assertSee('<meta name="robots" content="noindex, follow">', false);
})->with([
    'service' => '/services/not-a-service',
    'product' => '/products/not-a-product',
    'project' => '/work/not-a-project',
    'post' => '/blog/not-a-post',
    'page' => '/definitely-not-a-page',
]);

test('published case studies and articles render', function () {
    $project = Project::factory()->create();
    $post = Post::factory()->create();

    $this->get(route('work.show', $project->slug))
        ->assertOk()
        ->assertSee($project->title)
        ->assertSee($project->client);

    $this->get(route('journal.show', $post->slug))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee($post->category->name)
        ->assertSee('"@type":"BlogPosting"', false);
});

test('articles credit their author in the byline and the schema', function () {
    $author = User::factory()->create(['name' => 'Asha Mehta']);
    $post = Post::factory()->create(['user_id' => $author->id]);

    $this->get(route('journal.show', $post->slug))
        ->assertOk()
        ->assertSee('By Asha Mehta')
        ->assertSee('"author":{"@type":"Person","name":"Asha Mehta"', false);
});

test('articles without an author are credited to the studio', function () {
    $post = Post::factory()->create(['user_id' => null]);

    $this->get(route('journal.show', $post->slug))
        ->assertOk()
        ->assertDontSee('By ')
        ->assertSee('"author":{"@id":"'.url('/').'#organization"}', false);
});

test('drafts and scheduled entries are not publicly reachable', function () {
    $this->get(route('work.show', Project::factory()->draft()->create()->slug))->assertNotFound();
    $this->get(route('journal.show', Post::factory()->draft()->create()->slug))->assertNotFound();
    $this->get(route('journal.show', Post::factory()->scheduled()->create()->slug))->assertNotFound();
});

test('article markdown is rendered with raw HTML escaped', function () {
    $post = Post::factory()->create(['body' => "## Heading\n\n<script>alert(1)</script>"]);

    $this->get(route('journal.show', $post->slug))
        ->assertOk()
        ->assertSee('<h2>Heading</h2>', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('the logo portfolio is reachable by link only and never indexed', function () {
    $this->get(route('logo-portfolio'))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSee('Logos that')
        ->assertDontSee('Prepared for');

    $this->app['env'] = 'production';

    $this->get(route('logo-portfolio'))->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    $this->get(route('sitemap'))->assertDontSee(route('logo-portfolio'));
});

test('the logo portfolio is personalised for a lead with the input escaped', function () {
    $this->get(route('logo-portfolio', ['for' => 'Acme Co']))
        ->assertOk()
        ->assertSee('Prepared for Acme Co')
        ->assertSee('Let’s build the mark for Acme Co.');

    $this->get(route('logo-portfolio', ['for' => '<script>alert(1)</script>']))
        ->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('the studio email and phone link from the contact page, footer and schema', function () {
    config(['agency.email' => 'hello@theordinaryagency.com', 'agency.phone' => '+91 99744 57275']);

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('href="mailto:hello@theordinaryagency.com"', false)
        ->assertSee('href="tel:+919974457275"', false)
        ->assertSee('"telephone":"+91 99744 57275"', false);

    $this->get(route('about'))
        ->assertSee('href="tel:+919974457275"', false);
});
