<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\ServiceCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkController extends Controller
{
    private const PER_PAGE = 8;

    public function index(Request $request): View
    {
        $search = Str::limit(trim($request->string('q')->toString()), 100, '');

        $disciplines = ServiceCatalog::all()
            ->pluck('name')
            ->intersect(Project::published()->distinct()->pluck('discipline'))
            ->mapWithKeys(fn (string $name) => [Str::slug($name) => $name]);

        // Only allow-listed discipline slugs reach the query; anything else is ignored.
        $activeDiscipline = $disciplines->get($request->string('discipline')->toString());

        $isFiltered = $search !== '' || $activeDiscipline !== null;

        $projects = Project::published()
            ->search($search)
            ->when($activeDiscipline, fn ($query, string $discipline) => $query->where('discipline', $discipline))
            ->curated()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $leadProject = ! $isFiltered && $projects->onFirstPage()
            ? $projects->getCollection()->first(fn (Project $project): bool => $project->is_featured)
            : null;

        return view('work.index', [
            'projects' => $projects,
            'leadProject' => $leadProject,
            'gridProjects' => $leadProject ? $projects->getCollection()->reject(fn (Project $project): bool => $project->is($leadProject))->values() : $projects->getCollection(),
            'disciplines' => $disciplines,
            'search' => $search,
            'activeDiscipline' => $activeDiscipline,
            'hasAnyProjects' => $projects->total() > 0 || Project::published()->exists(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::published()->where('slug', $slug)->firstOrFail();

        $slugs = Project::published()->curated()->pluck('slug');
        $nextSlug = $slugs->count() > 1 ? $slugs[($slugs->search($project->slug) + 1) % $slugs->count()] : null;

        return view('work.show', [
            'project' => $project,
            'nextProject' => $nextSlug ? Project::published()->where('slug', $nextSlug)->first() : null,
            'relatedProjects' => Project::relatedTo($project)
                ->when($nextSlug, fn ($query, string $slug) => $query->where('slug', '!=', $slug))
                ->take(2)
                ->get(),
            'showsManufacturingLink' => in_array($project->slug, LandingPageController::MANUFACTURING_PROOF, true),
        ]);
    }
}
