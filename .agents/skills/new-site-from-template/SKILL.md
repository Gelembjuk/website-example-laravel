---
name: new-site-from-template
description: "Turns this template into a specific person's website. Use when the user describes the site they want (a bakery, a portfolio, a club, a small shop...), asks to rename, rebrand or restyle the template, to remove or switch off the blog, shop or contact form, to change the language or currency, or to replace the demo content with their own. Covers the interview, branding, modules, language, content, and checking the result."
---

# Make this template someone's site

The template is a working site. Change it step by step and keep it working: run `composer test`
after each step that touches PHP. Keep the patterns of the template (see the project guidelines);
the person will come back later and ask for more, and a consistent code base makes that easy.

## 0. Make sure it runs here first

On a fresh computer nothing may be installed. Check `php -v` (8.4 or newer), `composer -V`,
`node -v` (20 or newer), and that `php -m` lists intl, gd, zip, mbstring, bcmath, fileinfo,
pdo_sqlite. If something is missing, tell the user what to install and wait:
Laravel Herd (https://herd.laravel.com) on Windows and macOS installs PHP, Composer and Node with
the right extensions in one go; on Linux use the system packages. Do not hand-edit a Windows
`php.ini` unless the user prefers that. Then `composer setup`, and check the demo site opens
(`composer dev`, http://localhost:8000) before changing anything. If `.claude/skills/*` are
small text files instead of folders, run `php artisan app:sync-skills`.

## 1. Ask first, in one go

Unless the user already said, ask these together (offer the default in brackets) and wait:

1. What is the site, its name, and a one-line tagline?
2. Which parts are needed: blog, shop, contact form? (all three) Static pages are always there.
3. Language(s) of the site? (English)
4. For a shop: currency (EUR), countries it delivers to, flat shipping fee and free-shipping
   threshold, payment by bank transfer and/or card through Stripe?
5. Colours and logo: do they have a logo (SVG best) and a brand colour? A font they like?
6. Which pages: About, Delivery, Privacy, Terms, Contact... anything else?
7. Hosting: do they have one yet? Does it give SSH access? (This decides the deploy path later.)

Do not invent facts about their business. Leave clearly marked placeholders where text is missing.

## 2. Name and settings

- `.env`, `.env.example`, `deploy/env.production.example`: `APP_NAME`, `SITE_TAGLINE`,
  `SITE_DESCRIPTION`, `SITE_ADMIN_EMAIL`, `MAIL_FROM_ADDRESS`, `SITE_MODULE_*`, `SHOP_*`.
- `config/site.php` and `config/shop.php`: update the defaults to match (the `.env` wins, but
  defaults document the intent).
- `composer.json`: `name` and `description`. `package.json` needs no change.

## 3. Branding

- Brand colour: the three `--color-accent*` lines in `resources/css/app.css` (light) and the
  `.dark` block below them. Pick a colour with enough contrast for white text on buttons.
- Logo: `resources/views/components/app-logo-icon.blade.php` (an inline SVG using
  `currentColor`). Favicons: `public/favicon.svg`, `public/favicon.ico`, `public/apple-touch-icon.png`.
- Font: `vite.config.js` (`bunny('Font Name', ...)`, self-hosted at build time, no external
  requests) and `--font-sans` in `resources/css/app.css`.
- Home page: `resources/views/home.blade.php` (hero, featured products, latest posts).
- Admin panel colour: `Color::Zinc` in `app/Providers/Filament/AdminPanelProvider.php`.

After CSS/JS/Blade changes run `npm run build` (or keep `composer dev` running) and look at
the pages. Take screenshots if you have a browser tool; otherwise ask the user to look.

## 4. Modules

- Not needed now but maybe later: set `SITE_MODULE_<NAME>=false` in all env files. Done.
- Never needed: switching off is still the safe default. Delete code only if the user asks for
  it; the per-module file list is in `docs/ARCHITECTURE.md`. After deleting, run `composer test`
  and remove the module's tests too.

## 5. Language

- Single language other than English: set `APP_LOCALE` / `APP_FALLBACK_LOCALE` and
  `APP_FAKER_LOCALE`. Every visible string goes through `__()`, so create `lang/<locale>.json`
  with translations of all of them: collect the keys with
  `grep -rhoE "__\('([^']+)'" app resources/views | sort -u`, and also `trans_choice(` strings.
  Filament ships its own translations; Laravel's validation messages need `lang/<locale>/*.php`
  (ask before adding a package such as `laravel-lang/lang`).
- Several languages: that is a feature, not a setting. Discuss it first (URL prefixes,
  translated content columns); do not start it unasked.

## 6. Content

- Demo content lives in `database/seeders/Demo*Seeder.php` and is for development only
  (`DatabaseSeeder` refuses to run in production). Rewrite it to look like the user's site, so
  that `php artisan migrate:fresh --seed` shows a realistic preview.
- Real content is entered in the admin panel after deploying. If the user wants their pages
  ready on day one, write an idempotent `InitialContentSeeder` (using `updateOrCreate` by slug)
  that is safe to run in production with `php artisan db:seed --class=InitialContentSeeder --force`.
- Legal pages (Privacy, Terms): write sensible drafts, mark them as drafts for the owner to
  check, and say so. You are not their lawyer.

## 7. New features

For each new kind of thing they want (events, menu, team, gallery, bookings...), follow the
`add-content-type` skill. For anything bigger, agree on a short plan with the user first.

## 8. Finish

- `composer test` passes (Pint, PHPStan, tests).
- `php artisan migrate:fresh --seed`, open the site, click through: home, each module, a page,
  login, `/admin` (admin@example.com / password).
- Replace `README.md` with a short README for *their* site (what it is, how to run it, how to
  deploy: point to `docs/DEPLOY.md`). Keep `docs/`.
- Commit. If the project was cloned from the template's GitHub, the user should push to a
  repository of their own: `git remote set-url origin <their repo>`.
- Next step is usually putting it online: the `deploy-to-shared-hosting` skill.
