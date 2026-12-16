<?php

use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\CaseStudySeeder;
use Database\Seeders\GlobelinkCaseStudySeeder;
use Database\Seeders\NikkzyanCaseStudySeeder;
use Database\Seeders\NoorTeNakhraCaseStudySeeder;
use Database\Seeders\ShyamGraniteCaseStudySeeder;
use Database\Seeders\SkrutimCaseStudySeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
});

test('a full case study shows its results, overview, scope, testimonial and live site', function () {
    $project = Project::factory()->withCaseStudy()->inDiscipline('CRM Development')->create([
        'metrics' => [['value' => '3.2×', 'label' => 'more qualified leads']],
        'tech_stack' => ['Laravel', 'Filament'],
        'website_url' => 'https://client.example.com',
    ]);

    $response = $this->get(route('work.show', $project->slug));

    $response->assertSeeInOrder(['more qualified leads', '3.2×', 'The challenge', 'Our approach', 'The outcome', 'What we delivered', 'Built with'])
        ->assertSee($project->challenge)
        ->assertSee($project->testimonial_author)
        ->assertSee('href="https://client.example.com"', false)
        ->assertSee('href="'.route('services.show', 'crm-development').'"', false)
        ->assertSee('"@type":"Review"', false);
});

test('a bare project leaves out every empty overview section', function () {
    $project = Project::factory()->create();

    $this->get(route('work.show', $project->slug))
        ->assertSee($project->title)
        ->assertDontSee('The challenge')
        ->assertDontSee('What we delivered')
        ->assertDontSee('Visit the live site')
        ->assertDontSee('project-results', false);
});

test('half-filled results and testimonials stay hidden', function () {
    $project = Project::factory()->create([
        'metrics' => [['value' => '40%', 'label' => ''], ['value' => '', 'label' => 'faster']],
        'testimonial_quote' => 'Unattributed praise.',
    ]);

    $this->get(route('work.show', $project->slug))
        ->assertDontSee('project-results', false)
        ->assertDontSee('Unattributed praise.');
});

test('testimonials are escaped on the case study page', function () {
    $project = Project::factory()->create([
        'testimonial_quote' => '<script>alert(1)</script>',
        'testimonial_author' => 'Ada',
    ]);

    $this->get(route('work.show', $project->slug))
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('related work lists other published projects sharing a service', function () {
    $project = Project::factory()->inDiscipline('ERP Development')->create();
    $sharesService = Project::factory()->inDiscipline('CRM Development')->create(['services' => ['CRM Development', 'ERP Development']]);
    $unrelated = Project::factory()->inDiscipline('SEO')->create();
    $draft = Project::factory()->inDiscipline('ERP Development')->draft()->create();

    $related = Project::relatedTo($project)->get();

    expect($related->modelKeys())->toBe([$sharesService->id])
        ->and($related->modelKeys())->not->toContain($unrelated->id, $draft->id, $project->id);
});

test('the first featured project leads the unfiltered work page', function () {
    Project::factory()->create(['title' => 'Regular Build']);
    Project::factory()->featured()->withCaseStudy()->create(['title' => 'Flagship Build']);

    $this->get(route('work'))
        ->assertSeeInOrder(['Featured', 'Flagship Build', 'Read the case study', 'Regular Build']);
});

test('filtered or searched work pages skip the featured lead', function () {
    Project::factory()->featured()->create(['title' => 'Flagship Build']);

    $this->get(route('work', ['q' => 'Flagship']))
        ->assertSee('Flagship Build')
        ->assertDontSee('Read the case study');
});

test('staff can save results, scope and a testimonial from the editor', function () {
    Storage::fake('public');
    $project = Project::factory()->create(['cover_image' => UploadedFile::fake()->image('cover.jpg')->store('projects', 'public')]);
    $this->actingAs(User::factory()->create());

    Livewire::test(EditProject::class, ['record' => $project->getKey()])
        ->fillForm([
            'industry' => 'Manufacturing',
            'challenge' => 'Stock lived in three spreadsheets.',
            'metrics' => [['value' => '12h', 'label' => 'saved every month-end']],
            'tech_stack' => ['Laravel'],
            'testimonial_quote' => 'Month-end takes an afternoon now.',
            'testimonial_author' => 'Ravi Shah',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->fresh())
        ->industry->toBe('Manufacturing')
        ->challenge->toBe('Stock lived in three spreadsheets.')
        ->results->toBe([['value' => '12h', 'label' => 'saved every month-end']])
        ->tech_stack->toBe(['Laravel'])
        ->testimonial_author->toBe('Ravi Shah');
});

test('a testimonial quote needs a name', function () {
    Storage::fake('public');
    $project = Project::factory()->create(['cover_image' => UploadedFile::fake()->image('cover.jpg')->store('projects', 'public')]);
    $this->actingAs(User::factory()->create());

    Livewire::test(EditProject::class, ['record' => $project->getKey()])
        ->fillForm(['testimonial_quote' => 'Great work.', 'testimonial_author' => null])
        ->call('save')
        ->assertHasFormErrors(['testimonial_author' => 'required_with']);

    expect($project->fresh()->testimonial_quote)->toBeNull();
});

test('a project on a retired service can still be edited without losing it', function () {
    Storage::fake('public');
    $project = Project::factory()->inDiscipline('UI/UX Design')->create(['cover_image' => UploadedFile::fake()->image('cover.jpg')->store('projects', 'public')]);
    $this->actingAs(User::factory()->create());

    Livewire::test(EditProject::class, ['record' => $project->getKey()])
        ->assertFormSet(['discipline' => 'UI/UX Design'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->fresh()->discipline)->toBe('UI/UX Design');
});

test('duplicating a case study creates an unpublished copy with a free slug', function () {
    $project = Project::factory()->featured()->withCaseStudy()->create(['slug' => 'harbour-erp']);
    Project::factory()->create(['slug' => 'harbour-erp-copy']);
    $this->actingAs(User::factory()->create());

    Livewire::test(ListProjects::class)
        ->callAction(TestAction::make('replicate')->table($project));

    $copy = Project::where('slug', 'harbour-erp-copy-2')->sole();

    expect($copy)
        ->title->toBe($project->title.' (copy)')
        ->published_at->toBeNull()
        ->is_featured->toBeFalse()
        ->challenge->toBe($project->challenge);
});

test('staff can publish and unpublish several projects at once', function () {
    $drafts = Project::factory()->count(2)->draft()->create();
    $live = Project::factory()->create();
    $this->actingAs(User::factory()->create());

    Livewire::test(ListProjects::class)
        ->selectTableRecords($drafts->modelKeys())
        ->callAction(TestAction::make('publish')->table()->bulk());

    Livewire::test(ListProjects::class)
        ->selectTableRecords([$live->getKey()])
        ->callAction(TestAction::make('unpublish')->table()->bulk());

    expect($drafts->fresh()->every->isPublished())->toBeTrue()
        ->and($live->fresh()->published_at)->toBeNull();
});

test('the nikkzyan seeder publishes the case study with its mockups and keeps the original date on re-run', function () {
    Storage::fake('public');
    $this->seed(NikkzyanCaseStudySeeder::class);
    $firstPublished = Project::where('slug', 'nikkzyan')->sole()->published_at;

    $this->seed(NikkzyanCaseStudySeeder::class);

    $project = Project::where('slug', 'nikkzyan')->sole();
    expect($project->published_at->equalTo($firstPublished))->toBeTrue()
        ->and(collect($project->content)->where('type', 'video'))->toHaveCount(2);
    Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery, 'projects/nikkzyan/desktop-scroll.mp4', 'projects/nikkzyan/mobile-scroll.mp4']);
    $this->get(route('work.show', 'nikkzyan'))
        ->assertSee(Storage::disk('public')->url('projects/nikkzyan/desktop-scroll.mp4'))
        ->assertSee('href="https://nikkzyan.theordinaryagency.com"', false);
});

test('the noor te nakhra seeder publishes the store case study with its mockups and keeps the original date on re-run', function () {
    Storage::fake('public');
    $this->seed(NoorTeNakhraCaseStudySeeder::class);
    $firstPublished = Project::where('slug', 'noor-te-nakhra')->sole()->published_at;

    $this->seed(NoorTeNakhraCaseStudySeeder::class);

    $project = Project::where('slug', 'noor-te-nakhra')->sole();
    expect($project->published_at->equalTo($firstPublished))->toBeTrue()
        ->and(collect($project->content)->where('type', 'video'))->toHaveCount(2);
    Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery, 'projects/noor-te-nakhra/desktop-scroll.mp4', 'projects/noor-te-nakhra/mobile-scroll.mp4']);
    $this->get(route('work.show', 'noor-te-nakhra'))
        ->assertSee(Storage::disk('public')->url('projects/noor-te-nakhra/desktop-scroll.mp4'))
        ->assertSee('href="https://noortenakhra.in"', false)
        ->assertSee('href="'.route('services.show', 'ecommerce-development').'"', false);
});

test('the globelink seeder publishes the case study with its mockups and keeps the original date on re-run', function () {
    Storage::fake('public');
    $this->seed(GlobelinkCaseStudySeeder::class);
    $firstPublished = Project::where('slug', 'globelink')->sole()->published_at;

    $this->seed(GlobelinkCaseStudySeeder::class);

    $project = Project::where('slug', 'globelink')->sole();
    expect($project->published_at->equalTo($firstPublished))->toBeTrue()
        ->and(collect($project->content)->where('type', 'video'))->toHaveCount(2);
    Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery, 'projects/globelink/desktop-scroll.mp4', 'projects/globelink/mobile-scroll.mp4']);
    $this->get(route('work.show', 'globelink'))
        ->assertSee(Storage::disk('public')->url('projects/globelink/desktop-scroll.mp4'))
        ->assertSee('href="https://globelinksnl.com"', false);
});

test('the shyam granite seeder publishes the case study with its mockups and keeps the original date on re-run', function () {
    Storage::fake('public');
    $this->seed(ShyamGraniteCaseStudySeeder::class);
    $firstPublished = Project::where('slug', 'shyam-granite')->sole()->published_at;

    $this->seed(ShyamGraniteCaseStudySeeder::class);

    $project = Project::where('slug', 'shyam-granite')->sole();
    expect($project->published_at->equalTo($firstPublished))->toBeTrue()
        ->and(collect($project->content)->where('type', 'video'))->toHaveCount(2);
    Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery, 'projects/shyam-granite/desktop-scroll.mp4', 'projects/shyam-granite/mobile-scroll.mp4']);
    $this->get(route('work.show', 'shyam-granite'))
        ->assertSee(Storage::disk('public')->url('projects/shyam-granite/desktop-scroll.mp4'))
        ->assertSee('href="https://shyamgranite.com"', false);
});

test('the skrutim seeder publishes the case study with its mockups and keeps the original date on re-run', function () {
    Storage::fake('public');
    $this->seed(SkrutimCaseStudySeeder::class);
    $firstPublished = Project::where('slug', 'skrutim')->sole()->published_at;

    $this->seed(SkrutimCaseStudySeeder::class);

    $project = Project::where('slug', 'skrutim')->sole();
    expect($project->published_at->equalTo($firstPublished))->toBeTrue()
        ->and(collect($project->content)->where('type', 'video'))->toHaveCount(2);
    Storage::disk('public')->assertExists([$project->cover_image, ...$project->gallery, 'projects/skrutim/desktop-scroll.mp4', 'projects/skrutim/mobile-scroll.mp4']);
    $this->get(route('work.show', 'skrutim'))
        ->assertSee(Storage::disk('public')->url('projects/skrutim/desktop-scroll.mp4'))
        ->assertSee('href="https://skrutim.com"', false);
});

test('the case study seeder adds only the case studies that are missing and leaves existing ones untouched', function () {
    Storage::fake('public');
    $editedInAdmin = Project::factory()->create(['slug' => 'skrutim', 'title' => 'Skrutim, edited in admin']);

    $this->seed(CaseStudySeeder::class);

    expect(Project::pluck('slug')->sort()->values()->all())
        ->toBe(['globelink', 'nikkzyan', 'noor-te-nakhra', 'shyam-granite', 'skrutim'])
        ->and($editedInAdmin->fresh()->title)->toBe('Skrutim, edited in admin');
    Storage::disk('public')->assertExists('projects/globelink/cover.webp');
    Storage::disk('public')->assertMissing('projects/skrutim/cover.webp');

    Project::where('slug', 'globelink')->update(['title' => 'Globelink, edited in admin']);
    $this->seed(CaseStudySeeder::class);

    expect(Project::count())->toBe(5)
        ->and(Project::where('slug', 'globelink')->value('title'))->toBe('Globelink, edited in admin');
});
