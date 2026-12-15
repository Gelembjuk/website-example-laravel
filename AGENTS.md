<laravel-boost-guidelines>
=== .ai/project rules ===

# This project: a reference Laravel site

This repository is a **template**. People copy it and ask an agent to turn it into *their* site
(a bakery, a photographer, a club...). Your job then is to change content, branding and features
while keeping the patterns below, so the result stays as clean as the template.

- To turn the template into someone's site: activate the `new-site-from-template` skill.
- To add a new kind of content (events, recipes, team members...): activate `add-content-type`.
- To put the site online: activate `deploy-to-shared-hosting`. Read `docs/DEPLOY.md`.
- The map of the code and the reasons behind it: `docs/ARCHITECTURE.md`.

## Stack

Laravel 13, PHP 8.4+, Livewire 4 (class components), Flux UI (free), Tailwind 4, Filament 5 admin
panel at `/admin`, Fortify auth (email verification, 2FA, passkeys), Pest 5, Larastan level 7,
Pint. MySQL in production, SQLite locally and in tests.

## Target hosting: ordinary shared PHP + MySQL hosting

Everything must work on a host with **only PHP, MySQL and cron**. That means:

- No Node.js on the server: CSS/JS are built before upload (`deploy/build.sh`).
- No long-running processes: the queue is worked by the scheduler every minute
  (`routes/console.php`), so queued jobs must finish quickly. No Redis, no websockets, no Horizon.
- Database drivers for session, cache and queue. Files on the `public` disk (`storage:link`).
- Do not add a dependency that needs a PHP extension beyond the common ones (pdo_mysql, mbstring,
  intl, gd, zip, bcmath, fileinfo) or that needs a daemon.

## Modules

Blog, shop and contact form are modules, switched in `config/site.php` (`SITE_MODULE_*` in `.env`).
A module that is off answers 404 (`module:` route middleware), leaves the menus and the sitemap,
and its admin resources hide (`App\Filament\Concerns\BelongsToModule`). Static pages are always on.
When the owner does not need a module, prefer switching it off; delete its code only when asked,
following the file list in `docs/ARCHITECTURE.md`.

## Where things go

- Public pages that are only read: a controller + Blade view (`app/Http/Controllers`,
  `resources/views/{blog,shop,pages}`), layout `<x-layouts::site>`.
- Public pages that react (filters, cart, forms): a Livewire class component in `app/Livewire`
  with `#[Layout('layouts::site')]`, view in `resources/views/livewire`. Form fields and rules in a
  Livewire Form object (`app/Livewire/Forms`).
- Business operations (placing an order, marking it paid): an action class in `app/Actions`
  with one public `handle()` method, called from components, controllers and the admin panel alike.
- Admin screens: Filament resources in `app/Filament/Resources/<Plural>/` with the form in
  `Schemas/`, the table in `Tables/`. Shared field helpers in `app/Filament/Support`.
- Site-wide settings: `config/site.php`; shop settings: `config/shop.php`. Read them with `config()`;
  `env()` is only allowed inside `config/` (an arch test enforces it).
- Reusable public UI pieces: anonymous components in `resources/views/components/site`.

## Conventions that matter here

- **Money is integer cents** (`price = 1999` means 19.99). Never floats. Display with
  `App\Support\Money::format()` or Filament's `->money(divideBy: 100)`; admin inputs use
  `App\Filament\Support\MoneyInput`.
- **Prices are never trusted from the browser.** The cart stores only product ids and quantities;
  `PlaceOrder` re-reads prices and locks stock rows in a transaction.
- **Content is Markdown**, rendered with `Str::markdown(..., ['html_input' => 'strip'])`. Never
  output user-written HTML unescaped.
- **Slugs** come from `App\Models\Concerns\HasSlug`; routes bind models by slug. A new top-level
  page address must not clash: see `Page::RESERVED_SLUGS` and keep the `{page}` route LAST.
- **Authorization**: `is_admin` on users decides admin access (`User::canAccessPanel`). It is not
  mass-assignable; set it with `forceFill` or `php artisan app:make-admin`. Policies (e.g.
  `OrderPolicy`) serve both the site and Filament.
- **Models** declare `#[Fillable]`, typed `casts()`, `@property` docblocks, defaults in
  `$attributes` that match the migration, and factories with useful states. Strict mode is on
  outside production: lazy loading throws, so eager-load (`with()`) what views use.
- **Emails** are Markdown mailables, sent from queued listeners (`ShouldQueue` +
  `ShouldHandleEventsAfterCommit`) so pages never wait for the mail server.
- **Every visible text goes through `__()`**, so the site can be translated (`lang/*.json`).
- **SEO**: pass `title` and `description` to `<x-layouts::site>`; add new public URLs to
  `SitemapController`.

## Commands

- `composer setup` - first install: dependencies, `.env`, SQLite database with demo content, assets.
- `composer dev` - local server, queue, logs and Vite together. Demo admin: admin@example.com / password.
- `composer test` - Pint check, PHPStan, all tests. Run it before saying a change is done.
- `php artisan migrate:fresh --seed` - reset the local database to the demo content.
- `php artisan app:make-admin you@example.com` - make (or create) an administrator.
- `php artisan app:sync-skills` - after `boost:update`: copies `.ai/skills/` into `.claude/skills/`
  and `.agents/skills/` as real folders. Never commit symlinks there: Windows checkouts break them.
- `deploy/build.sh`, `deploy/deploy-ssh.sh`, `deploy/deploy-ftp.sh` - see `docs/DEPLOY.md`.

=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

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

- This site is deployed to ordinary shared PHP + MySQL hosting, not to a managed platform.
- Activate the `deploy-to-shared-hosting` skill whenever deploying, preparing the hosting, or
  troubleshooting the live site. The full guide is `docs/DEPLOY.md`; the scripts are in `deploy/`.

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

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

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

</laravel-boost-guidelines>
