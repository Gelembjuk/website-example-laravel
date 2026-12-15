---
name: add-content-type
description: "Adds a new kind of content or a new section to the site, end to end: database table, model, admin screens, public pages, sitemap, menu and tests. Use when the user wants events, recipes, a team page, a portfolio or gallery, testimonials, FAQs, a menu card, job offers, or any new list of things that an admin edits and visitors see."
---

# Add a new kind of content

The blog (`Post`, `Category`) is the model to copy for "things with their own page";
`Page` for simpler ones. Work through this list in order. Use `php artisan make:*` commands to
create files. Example names below are for "events"; use the real name.

## Decide first (ask if unclear)

- Fields: what does one item have? (title, date, place, picture, text...)
- Does each item need its own page (`/events/{slug}`), or is a list enough?
- Does the list react (filters, search)? Then it is a Livewire page; if it is only read, a
  controller + Blade view.
- Is it a module that could be switched off? Usually yes for a whole section: add
  `'events' => (bool) env('SITE_MODULE_EVENTS', true)` to `config/site.php`.

## Database and model

1. `php artisan make:model Event -mf --no-interaction`
2. Migration: `slug` unique if it has pages; money as `unsignedInteger` cents; dates as
   `timestamp`; a publish flag or `published_at` so admins can prepare items; indexes on columns
   you filter or sort by. Foreign keys with explicit `nullOnDelete()` / `cascadeOnDelete()` /
   `restrictOnDelete()`, chosen on purpose.
3. Model, like `app/Models/Post.php`: `#[Fillable([...])]`, `casts()`, `@property` docblock,
   `$attributes` defaults matching the migration, `HasSlug` if it has pages, a `#[Scope]`
   for "visible to visitors" (`published()` / `upcoming()`), relations with generic docblocks.
4. Factory with a realistic `definition()` and states (`draft()`, `past()`...).
5. Demo data in a new `database/seeders/Demo<Name>Seeder.php`, called from `DatabaseSeeder`.

## Admin panel

6. `php artisan make:filament-resource Event --generate --panel=admin --no-interaction`
   (add `--simple` for small lookup lists such as categories).
7. Tidy what was generated to match `app/Filament/Resources/Posts/`:
   - `$navigationIcon`, `$navigationGroup` (`App\Filament\NavigationGroup`, add a case if needed),
     `$navigationSort`, `$recordTitleAttribute`.
   - `use BelongsToModule;` and `protected static string $module = 'events';` if it is a module.
   - Form in `Schemas/`: main column + side column (`Group`/`Section`), `SlugFields::make()`,
     `MarkdownEditor` for long text, `FileUpload` on the `public` disk with a directory,
     `MoneyInput` for prices.
   - Table in `Tables/`: useful columns, `->searchable()`/`->sortable()`, filters, default sort,
     eager loading with `modifyQueryUsing(fn ($q) => $q->with(...))`.

## Public site

8. Routes in a new `routes/events.php`, included from `routes/web.php` with
   `Route::middleware('module:events')->group(base_path('routes/events.php'));` ABOVE the final
   `{page}` route. Add the new first URL segment (`events`) to `Page::RESERVED_SLUGS`.
9. Controller in `app/Http/Controllers/Events/` (or a Livewire component in `app/Livewire/Events/`
   with `#[Layout('layouts::site')]` and `#[Url]` filters, like `App\Livewire\Shop\ProductIndex`).
   Only visible items for visitors; let admins preview hidden ones (see `PostController::show`).
10. Views in `resources/views/events/`, wrapped in `<x-layouts::site :title :description>`.
    Reuse `x-site.page-header`, `x-site.container`, `x-site.prose`; make an
    `x-site.event-card` component if cards repeat. All text through `__()`.
11. Menu: add the link to the `$links` list in `resources/views/components/site/header.blade.php`
    (guarded by the module flag). Home page section in `home.blade.php` if it belongs there.
12. Sitemap: add the URLs in `app/Http/Controllers/SitemapController.php`.

## Tests (Pest, `tests/Feature/<Name>/`)

13. At least: visitors see published items and not hidden ones; the item page renders; hidden
    items 404 for visitors and show for admins; the admin list and create pages render and an
    admin can create one (`Livewire::test(CreateEvent::class)->fillForm([...])->call('create')`);
    the sitemap lists it; switching the module off gives 404.
14. `composer test` must pass: Pint, PHPStan level 7, all tests.
