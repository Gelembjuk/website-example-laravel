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
