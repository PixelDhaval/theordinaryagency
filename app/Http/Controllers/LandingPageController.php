<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

/**
 * Campaign landing pages. Copy mirrors content/pages/industries/manufacturing.md and
 * content/pages/locations/ahmedabad.md.
 */
class LandingPageController extends Controller
{
    /**
     * B2B case studies used as proof for manufacturers, in display order. Each one's case study
     * links back to the manufacturing page.
     *
     * @var list<string>
     */
    public const MANUFACTURING_PROOF = ['skrutim', 'shyam-granite', 'globelink'];

    public function manufacturing(): View
    {
        return view('industries.manufacturing', [
            'projects' => $this->proofProjects(),
        ]);
    }

    public function ahmedabad(): View
    {
        return view('locations.ahmedabad', [
            'projects' => $this->proofProjects(),
        ]);
    }

    /**
     * Published proof projects in the order given, skipping any that aren't live.
     *
     * @return Collection<int, Project>
     */
    private function proofProjects(): Collection
    {
        return Project::published()
            ->whereIn('slug', self::MANUFACTURING_PROOF)
            ->get()
            ->sortBy(fn (Project $project): int => array_search($project->slug, self::MANUFACTURING_PROOF, true))
            ->values();
    }
}
