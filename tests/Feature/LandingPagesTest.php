<?php

use App\Models\Project;

beforeEach(function () {
    $this->withoutVite();
});

dataset('landing pages', [
    'manufacturing' => ['industries.manufacturing'],
    'ahmedabad' => ['locations.ahmedabad'],
]);

test('landing pages publish service and FAQ schema scoped to the local area', function (string $route) {
    config(['agency.local_areas' => ['Ahmedabad', 'Sanand']]);

    $this->get(route($route))
        ->assertOk()
        ->assertSee('"@type":"Service"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('"areaServed":[{"@type":"City","name":"Ahmedabad"},{"@type":"City","name":"Sanand"},{"@type":"State","name":"Gujarat"}]', false);
})->with('landing pages');

test('landing pages offer a WhatsApp link to the agency number', function (string $route) {
    config(['agency.whatsapp' => '919900000000']);

    $this->get(route($route))
        ->assertOk()
        ->assertSee('https://wa.me/919900000000?text=', false);
})->with('landing pages');

test('landing pages show only the published manufacturing proof projects', function (string $route) {
    $skrutim = Project::factory()->create(['slug' => 'skrutim', 'title' => 'Skrutim Infra website']);
    $draftProof = Project::factory()->draft()->create(['slug' => 'globelink', 'title' => 'Globelink draft website']);
    $unrelated = Project::factory()->create(['slug' => 'noor-te-nakhra', 'title' => 'Noor Te Nakhra store']);

    $this->get(route($route))
        ->assertOk()
        ->assertSee(route('work.show', $skrutim->slug))
        ->assertDontSee($draftProof->title)
        ->assertDontSee($unrelated->title);
})->with('landing pages');

test('the founder block stays hidden until a founder name is configured', function (string $route) {
    config(['agency.founder' => ['name' => null, 'role' => 'Founder', 'bio' => null, 'photo' => null]]);

    $this->get(route($route))->assertOk()->assertDontSee('Who you’ll');

    config(['agency.founder' => ['name' => 'Asha Mehta', 'role' => 'Founder', 'bio' => 'Builds every site personally.', 'photo' => null]]);

    $this->get(route($route))
        ->assertOk()
        ->assertSee('Who you’ll')
        ->assertSee('Asha Mehta')
        ->assertSee('Builds every site personally.');
})->with('landing pages');

test('the CMS service page links to the manufacturing and Ahmedabad pages', function () {
    $this->get(route('services.show', 'cms-website-development'))
        ->assertOk()
        ->assertSee('href="/industries/manufacturing"', false)
        ->assertSee('href="/website-development-company-ahmedabad"', false);
});

test('only manufacturing proof case studies link to the manufacturing page', function () {
    $proof = Project::factory()->create(['slug' => 'shyam-granite']);
    $other = Project::factory()->create(['slug' => 'nikkzyan']);
    $link = 'Run a manufacturing or B2B business in Gujarat?';

    $this->get(route('work.show', $proof->slug))->assertOk()->assertSee($link);
    $this->get(route('work.show', $other->slug))->assertOk()->assertDontSee($link);
});
