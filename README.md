# Laravel site template

A small but complete website, built the way a Laravel site should be built in 2026, made to be
**copied and turned into your own site with [Claude Code](https://claude.com/claude-code)**, and
then put online on ordinary, cheap **PHP + MySQL hosting**.

It is a ceramics studio out of the box (demo content), with everything most small sites need:

- **Pages**: About, Delivery, Privacy, Terms... written in Markdown in the admin panel, shown in
  the menu or footer as you choose.
- **Blog**: posts with categories, cover pictures, drafts and scheduled posts, RSS feed.
- **Shop**: products and categories, search and filters, cart, checkout, bank transfer and card
  payments (Stripe), stock, order emails, order history for customers.
- **Contact form**: with spam protection; messages land in the admin panel and in your inbox.
- **Accounts**: registration, email confirmation, password reset, two-factor login, passkeys.
- **Admin panel** at `/admin`: content, products, orders, messages, users, a small dashboard.
- **SEO**: titles and descriptions, Open Graph, sitemap.xml, robots.txt, structured data.

Blog, shop and contact form can each be switched off with one line in `.env`.

## Built with

Laravel 13 · PHP 8.4+ · Livewire 4 · Flux UI · Tailwind CSS 4 · Filament 5 · Fortify ·
Pest 5 · Larastan · Pint · Laravel Boost

## Run it on your computer

You need PHP 8.4+, [Composer](https://getcomposer.org) and [Node.js](https://nodejs.org) 20+.
([Laravel Herd](https://herd.laravel.com) installs all of them in one go on macOS and Windows.)

```bash
git clone <this repository> my-site
cd my-site
composer setup      # installs everything, creates a local database with demo content
composer dev        # starts the site at http://localhost:8000
```

Demo logins (password `password`):

- `admin@example.com`: the administrator, try http://localhost:8000/admin
- `customer@example.com`: a customer with orders

### Starting on a fresh Windows computer

1. Install [Git for Windows](https://git-scm.com/download/win) (Claude Code on Windows uses its
   Git Bash, and you need git to get this template).
2. Install [Laravel Herd](https://herd.laravel.com/windows): PHP 8.4+, Composer and Node.js with
   the PHP extensions this site needs already switched on. (A plain PHP install on Windows ships
   with intl, gd, zip and others switched off in `php.ini`.)
3. Install [Claude Code](https://claude.com/claude-code), open a new terminal in an empty folder,
   start `claude` and say, for example:

   > Build me my own online store from the template https://github.com/Gelembjuk/website-example-laravel

Everything for working on the site runs on Windows itself. For putting it online over SSH or FTP
the deploy scripts need Linux tools (`rsync`, `lftp`): use WSL, see
[docs/DEPLOY.md](docs/DEPLOY.md#on-windows).

## Make it your site with Claude Code

Open the folder in Claude Code and describe what you want, for example:

> Make this the site of my bakery "Crumb & Co" in Lviv. I need the blog and the contact form,
> no shop. The site should be in Ukrainian. Our colour is dark green.

The project carries its own instructions for Claude (`CLAUDE.md`, `AGENTS.md`, `.claude/skills/`):
how the code is organised, the rules to keep, and step-by-step skills for

- turning the template into your site (`new-site-from-template`),
- adding new kinds of content, such as events or a team page (`add-content-type`),
- putting it online on shared hosting (`deploy-to-shared-hosting`).

It also comes with [Laravel Boost](https://github.com/laravel/boost), an MCP server that lets
Claude read the database schema, the logs and the documentation of the exact package versions used.

Other agents (Codex, Cursor, Copilot...) read `AGENTS.md`, which says the same.

## Put it online

See **[docs/DEPLOY.md](docs/DEPLOY.md)**: what the hosting must have, and deploying over SSH,
over FTP only, or by uploading a zip. In short:

```bash
cp deploy/deploy.env.example deploy/deploy.env                # fill in
cp deploy/env.production.example deploy/.env.production       # fill in
deploy/deploy-ssh.sh                                          # or deploy/deploy-ftp.sh
```

## Checks

```bash
composer test       # code style (Pint), static analysis (PHPStan level 7), all tests (Pest)
```

The same runs on GitHub Actions for every push, on SQLite and on MySQL.

## How it is built

**[docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)**: where everything lives, which files belong to
which module, and the reasons behind the main decisions.

## License

MIT. Use it for anything.
