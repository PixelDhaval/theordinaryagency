<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Adds every bundled portfolio case study that isn't in the database yet. Projects that already exist are left
 * untouched, so edits made in /admin survive. Safe to run in production and to re-run:
 *
 *     php artisan db:seed --class=CaseStudySeeder --force
 *
 * To overwrite an existing case study with its bundled copy and media, run its own seeder instead.
 */
class CaseStudySeeder extends Seeder
{
    /** @var array<string, class-string<Seeder>> Project slug => the seeder that adds it. */
    private const CASE_STUDIES = [
        NikkzyanCaseStudySeeder::SLUG => NikkzyanCaseStudySeeder::class,
        NoorTeNakhraCaseStudySeeder::SLUG => NoorTeNakhraCaseStudySeeder::class,
        GlobelinkCaseStudySeeder::SLUG => GlobelinkCaseStudySeeder::class,
        ShyamGraniteCaseStudySeeder::SLUG => ShyamGraniteCaseStudySeeder::class,
        SkrutimCaseStudySeeder::SLUG => SkrutimCaseStudySeeder::class,
    ];

    public function run(): void
    {
        foreach (self::CASE_STUDIES as $slug => $seeder) {
            if (Project::where('slug', $slug)->exists()) {
                $this->command?->line("  Skipping {$slug}: already added.");

                continue;
            }

            $this->call($seeder);
        }
    }
}
