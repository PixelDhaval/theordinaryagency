<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\ServiceCatalog;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;

#[Fillable([
    'title', 'slug', 'client', 'industry', 'location', 'discipline', 'services', 'year', 'duration', 'website_url',
    'summary', 'challenge', 'approach', 'outcome', 'metrics', 'deliverables', 'tech_stack',
    'testimonial_quote', 'testimonial_author', 'testimonial_role',
    'content', 'cover_image', 'gallery', 'is_featured', 'sort_order', 'published_at',
    'meta_title', 'meta_description', 'og_image', 'canonical_url', 'noindex',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasSeo;

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'metrics' => 'array',
            'deliverables' => 'array',
            'tech_stack' => 'array',
            'content' => 'array',
            'gallery' => 'array',
            'year' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
            'noindex' => 'boolean',
        ];
    }

    /** Live on the site: has a publish date that has already passed. */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Featured first, then the manual sort order, then newest. */
    #[Scope]
    protected function curated(Builder $query): void
    {
        $query->orderByDesc('is_featured')->orderBy('sort_order')->latest('published_at');
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->whereLike('title', "%{$term}%")
                ->orWhereLike('client', "%{$term}%")
                ->orWhereLike('summary', "%{$term}%");
        });
    }

    /** Other published projects sharing this one's discipline or any of its services, best first. */
    #[Scope]
    protected function relatedTo(Builder $query, Project $project): void
    {
        $query->published()
            ->whereKeyNot($project->getKey())
            ->where(function (Builder $query) use ($project): void {
                $query->where('discipline', $project->discipline);

                foreach ($project->services ?? [] as $service) {
                    $query->orWhereJsonContains('services', $service);
                }
            })
            ->curated();
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    /** Whether the challenge / approach / outcome overview has anything to show. */
    public function hasNarrative(): bool
    {
        return filled($this->challenge) || filled($this->approach) || filled($this->outcome);
    }

    public function hasTestimonial(): bool
    {
        return filled($this->testimonial_quote) && filled($this->testimonial_author);
    }

    /**
     * Results with both a value and a label, in the order entered.
     *
     * @return Attribute<list<array{value: string, label: string}>, never>
     */
    protected function results(): Attribute
    {
        return Attribute::get(fn (): array => collect($this->metrics ?? [])
            ->filter(fn (mixed $metric): bool => is_array($metric) && filled($metric['value'] ?? null) && filled($metric['label'] ?? null))
            ->map(fn (array $metric): array => ['value' => (string) $metric['value'], 'label' => (string) $metric['label']])
            ->values()
            ->all());
    }

    /**
     * The services this project used that still have a live service page, for internal links.
     *
     * @return Attribute<Collection<int, Fluent<string, mixed>>, never>
     */
    protected function servicePages(): Attribute
    {
        return Attribute::get(fn (): Collection => collect($this->services ?: [$this->discipline])
            ->map(fn (string $name) => ServiceCatalog::all()->firstWhere('name', $name))
            ->filter()
            ->values());
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null);
    }

    /**
     * @return Attribute<list<string>, never>
     */
    protected function galleryUrls(): Attribute
    {
        return Attribute::get(fn (): array => collect($this->gallery ?? [])
            ->map(fn (string $path): string => Storage::disk('public')->url($path))
            ->values()
            ->all());
    }
}
