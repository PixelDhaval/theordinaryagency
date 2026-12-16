<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Support\ServiceCatalog;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('')
                    ->disk('public')
                    ->visibility('public')
                    ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Project $record): string => $record->client),
                TextColumn::make('client')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('discipline')
                    ->label('Service')
                    ->badge()
                    ->color(fn (string $state): string => ServiceCatalog::all()->contains('name', $state) ? 'gray' : 'warning')
                    ->tooltip(fn (string $state): ?string => ServiceCatalog::all()->contains('name', $state) ? null : 'Retired service - pick a current one'),
                TextColumn::make('industry')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('completeness')
                    ->label('Case study')
                    ->state(fn (Project $record): string => self::completeness($record).'/5')
                    ->badge()
                    ->color(fn (Project $record): string => match (true) {
                        self::completeness($record) >= 5 => 'success',
                        self::completeness($record) >= 3 => 'warning',
                        default => 'gray',
                    })
                    ->tooltip('Overview sections filled in: challenge, approach, outcome, results, testimonial.'),
                ToggleColumn::make('is_featured')
                    ->label('Featured'),
                TextColumn::make('status')
                    ->state(fn (Project $record): string => match (true) {
                        $record->published_at === null => 'Draft',
                        $record->published_at->isFuture() => 'Scheduled',
                        default => 'Published',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Published' => 'success',
                        'Scheduled' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('year')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('discipline')
                    ->label('Service')
                    ->options(ServiceCatalog::all()->pluck('name', 'name')->all()),
                SelectFilter::make('industry')
                    ->options(fn (): array => Project::query()->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry', 'industry')->all()),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
                SelectFilter::make('status')
                    ->options(['published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Draft'])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'published' => $query->published(),
                        'scheduled' => $query->where('published_at', '>', now()),
                        'draft' => $query->whereNull('published_at'),
                        default => $query,
                    }),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Project $record): string => route('work.show', $record->slug))
                    ->openUrlInNewTab()
                    ->visible(fn (Project $record): bool => $record->isPublished()),
                EditAction::make(),
                ActionGroup::make([
                    ReplicateAction::make()
                        ->label('Duplicate as draft')
                        ->excludeAttributes(['published_at', 'is_featured'])
                        ->beforeReplicaSaved(function (Project $replica): void {
                            $replica->title = $replica->title.' (copy)';
                            $replica->slug = self::uniqueSlug($replica->slug);
                            $replica->sort_order = (int) Project::max('sort_order') + 1;
                        })
                        ->successRedirectUrl(fn (Project $replica): string => ProjectResource::getUrl('edit', ['record' => $replica])),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label('Publish now')
                        ->icon(Heroicon::OutlinedEye)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records
                            ->reject(fn (Project $record): bool => $record->isPublished())
                            ->each(fn (Project $record) => $record->update(['published_at' => now()])))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')
                        ->label('Move to drafts')
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each(fn (Project $record) => $record->update(['published_at' => null])))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /** How many of the five overview sections a case study has filled in. */
    private static function completeness(Project $record): int
    {
        return collect([
            filled($record->challenge),
            filled($record->approach),
            filled($record->outcome),
            $record->results !== [],
            $record->hasTestimonial(),
        ])->filter()->count();
    }

    private static function uniqueSlug(string $slug): string
    {
        $base = Str::of($slug)->replaceMatches('/-copy(-\d+)?$/', '')->append('-copy')->toString();
        $candidate = $base;
        $suffix = 2;

        while (Project::where('slug', $candidate)->exists()) {
            $candidate = $base.'-'.$suffix++;
        }

        return $candidate;
    }
}
