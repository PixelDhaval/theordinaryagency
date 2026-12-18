<?php

use App\Models\Post;
use App\Models\User;
use Database\Seeders\GlobelinkCaseStudySeeder;
use Database\Seeders\JournalSeeder;
use Database\Seeders\NikkzyanCaseStudySeeder;
use Database\Seeders\NoorTeNakhraCaseStudySeeder;
use Database\Seeders\ShyamGraniteCaseStudySeeder;
use Database\Seeders\SkrutimCaseStudySeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
});

test('the journal seeder publishes every article on its scheduled date in its category', function () {
    $owner = User::factory()->create();
    User::factory()->create();

    $this->travelTo('2027-02-01');
    $this->seed(JournalSeeder::class);

    expect(Post::published()->count())->toBe(count(JournalSeeder::POSTS));

    $post = Post::with('category')->where('slug', 'construction-company-website-lessons')->sole();
    expect($post->published_at->toDateTimeString())->toBe('2026-12-07 04:30:00')
        ->and($post->category->name)->toBe('Websites & Commerce')
        ->and($post->reading_time)->toBeGreaterThan(1)
        ->and($post->user_id)->toBe($owner->id);

    $this->get(route('journal.show', $post->slug))
        ->assertOk()
        ->assertSee('<title>'.e($post->meta_title).'</title>', false)
        ->assertSee('href="/work/skrutim"', false);
});

test('scheduled articles stay off the site until their publish date', function () {
    $this->travelTo('2026-12-18 12:00:00');
    $this->seed(JournalSeeder::class);

    $this->get(route('journal.show', 'construction-company-website-lessons'))->assertOk();
    $this->get(route('journal.show', 'who-updates-your-website-cms-for-manufacturers'))->assertNotFound();
    $this->get(route('journal'))->assertDontSee('Who updates your website?');

    $this->travelTo('2027-01-25 04:30:00');

    $this->get(route('journal.show', 'who-updates-your-website-cms-for-manufacturers'))->assertOk();
});

test('re-running the journal seeder keeps articles edited in the admin', function () {
    $this->seed(JournalSeeder::class);
    Post::where('slug', 'custom-crm-vs-zoho-hubspot')->update(['title' => 'Edited in the admin']);

    $this->seed(JournalSeeder::class);

    expect(Post::count())->toBe(count(JournalSeeder::POSTS))
        ->and(Post::where('slug', 'custom-crm-vs-zoho-hubspot')->value('title'))->toBe('Edited in the admin');
});

test('the journal seeder adds bundled cover photos and fills in missing covers on re-run', function () {
    $this->seed(JournalSeeder::class);

    expect(Post::whereNull('cover_image')->count())->toBe(0)
        ->and(Post::where('slug', 'export-website-checklist-gujarat')->value('cover_image'))->toBe('posts/export-website-checklist-gujarat.webp');
    Storage::disk('public')->assertExists('posts/export-website-checklist-gujarat.webp');

    Post::where('slug', 'export-website-checklist-gujarat')->update(['cover_image' => null]);
    Post::where('slug', 'manufacturing-company-website-checklist')->update(['cover_image' => 'posts/chosen-in-admin.webp']);

    $this->seed(JournalSeeder::class);

    expect(Post::where('slug', 'export-website-checklist-gujarat')->value('cover_image'))->toBe('posts/export-website-checklist-gujarat.webp')
        ->and(Post::where('slug', 'manufacturing-company-website-checklist')->value('cover_image'))->toBe('posts/chosen-in-admin.webp');
});

test('re-running the journal seeder credits articles seeded before an admin existed', function () {
    $this->seed(JournalSeeder::class);
    expect(Post::whereNull('user_id')->count())->toBe(count(JournalSeeder::POSTS));

    $owner = User::factory()->create();
    $this->seed(JournalSeeder::class);

    expect(Post::where('user_id', $owner->id)->count())->toBe(count(JournalSeeder::POSTS));
});

test('journal articles link only to pages and images that exist, and only to articles already live on their date', function () {
    $caseStudies = [
        GlobelinkCaseStudySeeder::SLUG, NikkzyanCaseStudySeeder::SLUG, NoorTeNakhraCaseStudySeeder::SLUG,
        ShyamGraniteCaseStudySeeder::SLUG, SkrutimCaseStudySeeder::SLUG,
    ];

    foreach (JournalSeeder::POSTS as $slug => $post) {
        preg_match_all('/\]\((\/[^)]*)\)/', file_get_contents(database_path("seeders/journal/{$slug}.md")), $matches);

        foreach (array_unique($matches[1]) as $path) {
            if (str_starts_with($path, '/img/')) {
                expect(public_path($path))->toBeFile();
            } elseif (str_starts_with($path, '/work/')) {
                expect($caseStudies)->toContain(substr($path, 6));
            } elseif (str_starts_with($path, '/journal/')) {
                $target = JournalSeeder::POSTS[substr($path, 9)] ?? null;

                expect($target)->not->toBeNull("{$slug} links to an unknown article: {$path}")
                    ->and($target['published_at'] <= $post['published_at'])->toBeTrue("{$slug} links to {$path} before it is published");
            } else {
                $this->get($path)->assertOk();
            }
        }
    }
});

test('journal cards without a cover image show a typographic cover instead of an empty image', function () {
    $post = Post::factory()->create(['cover_image' => null, 'title' => 'An article without a cover']);

    $this->get(route('journal'))
        ->assertOk()
        ->assertSee($post->title)
        ->assertDontSee('<img src=""', false);
});
