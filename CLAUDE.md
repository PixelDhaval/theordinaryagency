<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package - do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain-don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the feature tests pass, ask the user to run the complete suite with `php artisan test --compact`.

</laravel-boost-guidelines>

## Project Context: The Ordinary Agency

This app is the marketing site for **The Ordinary Agency**, a web and software development studio. Services sit in three segments (`App\Support\ServiceCatalog::segments()`): **Websites & Commerce** (Website Development, CMS Website Development, E-commerce Development), **Business Software** (CRM, ERP, SaaS Development) and **Growth** (SEO). The studio's own products, **FinZero** (accounting and invoicing SaaS) and **The Vow Theory** (digital wedding invitations and websites), live in `App\Support\ProductCatalog` at `/products/{slug}`. The old design services were retired on 2026-12-08 and 301-redirect via `ServiceCatalog::retiredSlugs()`. Brand: black-and-white only, minimal and elegant, motion/video-driven landing page. Before writing copy, building pages, or touching styling, read the relevant files below - they are the source of truth, not something to re-derive or invent.

### Content & SEO briefs - `content/briefs/*.md`

One file per page (`home.md`, `about.md`, `services.md`, `work.md`, `process.md`, `journal.md`, `contact.md`, plus `services/*.md` for each of the seven service pages and `products/*.md` for each product). Each brief documents search intent, competitor analysis, the winning content outline, meta tags, and internal linking for that page. Read the matching brief before changing a page's structure, headings, or SEO metadata.

### Final page copy - `content/pages/*.md`

Mirrors `content/briefs/` one-to-one and is the **finished, approved copy** to implement in Blade views - not a draft. Each file opens with an HTML comment block giving the meta title, meta description, and URL for that route. Some sections are explicitly marked as placeholders in italics (e.g. "Add 3–6 case studies here," "omit this section entirely until you have genuine, permissioned examples") - treat those as conditional sections to render only once real content exists, never fill them with invented/placeholder content.

### Design system - `design.md`

Project-root design specification covering brand principles, the logo mark (`public/img/logo/` - see the file for the light/dark naming convention, which describes the *background* the file suits, not the mark's own color), the black/white color token system, typography (self-hosted TT Firs Neue + Adam in `public/fonts/`, no italics - accents use the `.accent` class; the Firs Neue file is a trial license that must be replaced before launch), layout/grid, the motion system, component specs, and a page-by-page layout mapping to `content/pages/`. Read it before any frontend/CSS work - it defines the `@theme` tokens in `resources/css/app.css` and the motion approach (GSAP modules in `resources/js/modules/`, Phosphor Blade icons).

### Dynamic content - Filament admin (`/admin`)

Work (`Project`), Journal (`Post` + `Category`) and contact-form enquiries (`ContactSubmission`) live in the database and are managed in the Filament v5 panel at `/admin` (resources in `app/Filament/Resources`). Static pages (services, products, about, process) still come from `content/pages/*.md`, `App\Support\ServiceCatalog` and `App\Support\ProductCatalog`. Two hand-built landing pages, `/industries/manufacturing` and `/website-development-company-ahmedabad` (`LandingPageController`, views in `resources/views/industries/` and `resources/views/locations/`), mirror `content/pages/industries/` and `content/pages/locations/`. Their schema `areaServed` comes from `agency.local_areas`. The shared "Who you'll work with" partial stays hidden until `agency.founder.name` is set. Product pages must only state owner-confirmed facts: no features, pricing or launch status until confirmed. Projects are structured case studies: context (industry, location, timeline, live URL), challenge / approach / outcome, key results (`metrics`), deliverables, tech stack and an optional testimonial, plus free-form story blocks. Each overview section renders only when filled in, the admin shows a 0–5 completeness badge, and the first featured project leads `/work`. Posts have an author (`user_id` → `User`, defaulting to the signed-in admin), shown as the article byline and `Person` schema. Posts and projects share SEO override fields via `App\Models\Concerns\HasSeo` and `App\Filament\Schemas\SeoSection`; only records with a past `published_at` appear publicly (`published()` scope). Real case studies (`CaseStudySeeder`) and journal articles (`JournalSeeder`, bodies in `database/seeders/journal/*.md`) are seeded in every environment and skip records that already exist. Local sample data comes from `Database\Seeders\SampleContentSeeder` (never seeded in production). Uploaded images use the `public` disk, so `APP_URL` must match the site's domain.
