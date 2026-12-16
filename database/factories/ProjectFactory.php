<?php

namespace Database\Factories;

use App\Models\Project;
use App\Support\ServiceCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));
        $discipline = fake()->randomElement(ServiceCatalog::all()->pluck('name')->all());

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'client' => fake()->company(),
            'discipline' => $discipline,
            'services' => [$discipline],
            'year' => fake()->numberBetween(2018, (int) now()->format('Y')),
            'summary' => fake()->sentence(12),
            'content' => [
                ['type' => 'markdown', 'data' => ['body' => collect(fake()->paragraphs(3))->implode("\n\n")]],
            ],
            'published_at' => fake()->dateTimeBetween('-1 year', '-1 day'),
        ];
    }

    /** A fully written case study: every overview section, results and a testimonial. */
    public function withCaseStudy(): static
    {
        return $this->state(fn (): array => [
            'industry' => fake()->randomElement(['Retail', 'Manufacturing', 'Hospitality', 'Healthcare', 'Logistics']),
            'location' => fake()->city().', India',
            'duration' => fake()->numberBetween(4, 20).' weeks',
            'website_url' => fake()->url(),
            'challenge' => fake()->paragraph(),
            'approach' => fake()->paragraph(),
            'outcome' => fake()->paragraph(),
            'metrics' => [
                ['value' => fake()->numberBetween(2, 9).'×', 'label' => 'more enquiries'],
                ['value' => fake()->numberBetween(20, 80).'%', 'label' => 'faster page loads'],
            ],
            'deliverables' => ['UI design', 'Back-end development', 'Admin panel'],
            'tech_stack' => ['Laravel', 'Filament', 'Tailwind CSS'],
            'testimonial_quote' => fake()->sentence(16),
            'testimonial_author' => fake()->name(),
            'testimonial_role' => 'Founder, '.fake()->company(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['published_at' => null]);
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }

    public function inDiscipline(string $discipline): static
    {
        return $this->state(fn (): array => ['discipline' => $discipline, 'services' => [$discipline]]);
    }

    public function noindex(): static
    {
        return $this->state(fn (): array => ['noindex' => true]);
    }
}
