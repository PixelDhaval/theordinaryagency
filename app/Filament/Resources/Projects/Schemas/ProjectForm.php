<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Filament\Schemas\SeoSection;
use App\Models\Project;
use App\Support\ServiceCatalog;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/**
 * The case-study editor. Every overview section on the public page (results, challenge / approach / outcome,
 * scope, testimonial) is optional and only renders once it has content.
 */
class ProjectForm
{
    private const TECH_SUGGESTIONS = [
        'Laravel', 'Filament', 'Livewire', 'Tailwind CSS', 'Alpine.js', 'GSAP', 'Vue', 'React', 'Next.js',
        'WordPress', 'WooCommerce', 'Shopify', 'MySQL', 'PostgreSQL', 'Redis', 'Razorpay', 'Stripe', 'AWS',
        'Laravel Cloud', 'Cloudflare', 'Figma',
    ];

    private const DELIVERABLE_SUGGESTIONS = [
        'Discovery workshop', 'Sitemap & content plan', 'UI design', 'Design system', 'Front-end development',
        'Back-end development', 'Admin panel', 'CMS setup', 'Payment integration', 'Data migration',
        'API integration', 'Technical SEO', 'Content strategy', 'Training & handover', 'Ongoing support',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Tabs::make('Case study')
                    ->columnSpan(2)
                    ->persistTabInQueryString()
                    ->tabs([
                        self::overviewTab(),
                        self::caseStudyTab(),
                        self::resultsTab(),
                        self::storyTab(),
                        self::mediaTab(),
                    ]),

                Section::make('Publishing')
                    ->columnSpan(1)
                    ->schema([
                        DateTimePicker::make('published_at')
                            ->label('Publish date')
                            ->native(false)
                            ->helperText('Empty keeps it as a draft. A future date schedules it.'),
                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->helperText('Featured projects lead the Work page and appear on the home page.'),
                        TextInput::make('website_url')
                            ->label('Live website')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://')
                            ->helperText('Adds a “Visit the live site” link to the case study.'),
                    ]),

                SeoSection::make('projects')->columnSpanFull(),
            ]);
    }

    private static function overviewTab(): Tab
    {
        return Tab::make('Overview')
            ->icon(Heroicon::OutlinedIdentification)
            ->columns(2)
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                        if (($get('slug') ?? '') !== Str::slug((string) $old)) {
                            return;
                        }

                        $set('slug', Str::slug((string) $state));
                    }),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->prefix('/work/'),
                TextInput::make('client')
                    ->required()
                    ->maxLength(255),
                TextInput::make('industry')
                    ->maxLength(255)
                    ->datalist(fn (): array => Project::query()->whereNotNull('industry')->distinct()->orderBy('industry')->pluck('industry')->all())
                    ->helperText('e.g. Retail, Manufacturing, Hospitality. Reuse existing names so they group together.'),
                TextInput::make('location')
                    ->maxLength(255)
                    ->placeholder('Ahmedabad, India'),
                TextInput::make('year')
                    ->numeric()
                    ->minValue(1990)
                    ->maxValue((int) now()->addYear()->format('Y')),
                TextInput::make('duration')
                    ->label('Timeline')
                    ->maxLength(60)
                    ->placeholder('10 weeks'),
                Select::make('discipline')
                    ->label('Primary service')
                    ->options(fn (?Project $record): array => self::serviceOptions($record?->discipline))
                    ->required()
                    ->helperText('Drives the Work page filter and the case studies shown on that service page.'),
                CheckboxList::make('services')
                    ->label('All services involved')
                    ->options(fn (?Project $record): array => self::serviceOptions(...($record?->services ?? [])))
                    ->columns(2)
                    ->columnSpanFull(),
                Textarea::make('summary')
                    ->required()
                    ->rows(3)
                    ->maxLength(300)
                    ->helperText('One-line outcome shown on cards and under the title; also the default meta description.')
                    ->columnSpanFull(),
            ]);
    }

    private static function caseStudyTab(): Tab
    {
        return Tab::make('Challenge & approach')
            ->icon(Heroicon::OutlinedLightBulb)
            ->schema([
                Textarea::make('challenge')
                    ->label('The challenge')
                    ->rows(4)
                    ->maxLength(1200)
                    ->helperText('What was broken, slow or missing before we started? Be specific.'),
                Textarea::make('approach')
                    ->label('Our approach')
                    ->rows(5)
                    ->maxLength(1600)
                    ->helperText('What we built and the key decisions behind it.'),
                Textarea::make('outcome')
                    ->label('The outcome')
                    ->rows(4)
                    ->maxLength(1200)
                    ->helperText('What changed for the client after launch.'),
                TagsInput::make('deliverables')
                    ->label('What we delivered')
                    ->suggestions(self::DELIVERABLE_SUGGESTIONS)
                    ->reorderable(),
                TagsInput::make('tech_stack')
                    ->label('Tech stack')
                    ->suggestions(self::TECH_SUGGESTIONS)
                    ->reorderable(),
            ]);
    }

    private static function resultsTab(): Tab
    {
        return Tab::make('Results & testimonial')
            ->icon(Heroicon::OutlinedChartBar)
            ->schema([
                Repeater::make('metrics')
                    ->label('Key results')
                    ->helperText('Real, measurable numbers only - up to four, shown large on the case study and the first one on cards.')
                    ->schema([
                        TextInput::make('value')
                            ->required()
                            ->maxLength(20)
                            ->placeholder('3.2×'),
                        TextInput::make('label')
                            ->required()
                            ->maxLength(80)
                            ->placeholder('more enquiries in 90 days'),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->maxItems(4)
                    ->defaultItems(0)
                    ->addActionLabel('Add result')
                    ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '').' '.($state['label'] ?? '')) ?: null),
                Section::make('Client testimonial')
                    ->description('Only with the client’s permission. Shown when both the quote and the name are filled in.')
                    ->columns(2)
                    ->schema([
                        Textarea::make('testimonial_quote')
                            ->label('Quote')
                            ->rows(3)
                            ->maxLength(600)
                            ->columnSpanFull(),
                        TextInput::make('testimonial_author')
                            ->label('Name')
                            ->maxLength(120)
                            ->requiredWith('testimonial_quote'),
                        TextInput::make('testimonial_role')
                            ->label('Role & company')
                            ->maxLength(160)
                            ->placeholder('Founder, Halden Coffee Co.'),
                    ]),
            ]);
    }

    private static function storyTab(): Tab
    {
        return Tab::make('Story blocks')
            ->icon(Heroicon::OutlinedRectangleStack)
            ->schema([
                ProjectContentBuilder::make()
                    ->hiddenLabel()
                    ->helperText('Optional long-form story: text, image, video and custom HTML blocks, shown after the overview. Drag to reorder.'),
            ]);
    }

    private static function mediaTab(): Tab
    {
        return Tab::make('Media')
            ->icon(Heroicon::OutlinedPhoto)
            ->schema([
                FileUpload::make('cover_image')
                    ->label('Cover image')
                    ->required()
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('projects')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(4096)
                    ->helperText('Used on cards and as the case study hero. Landscape, at least 2000px wide.'),
                FileUpload::make('gallery')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->image()
                    ->panelLayout('grid')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('projects/gallery')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(4096)
                    ->maxFiles(12),
            ]);
    }

    /**
     * Current service names, plus any retired name a record still uses so editing it never blanks the field.
     *
     * @return array<string, string>
     */
    private static function serviceOptions(?string ...$currentValues): array
    {
        return ServiceCatalog::all()->pluck('name', 'name')
            ->union(collect($currentValues)->filter()->mapWithKeys(fn (string $name) => [$name => $name.' (retired)']))
            ->all();
    }
}
