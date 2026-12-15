---
name: deploy-to-shared-hosting
description: "Puts the site online on ordinary shared PHP + MySQL hosting (cPanel, Plesk, Hostinger, DirectAdmin and similar) and updates it later. Use when the user wants to publish or deploy the site, set up hosting, a domain, the database, email sending, cron, HTTPS or Stripe webhooks on the live site, or when the live site shows an error after a deploy."
---

# Deploy to shared hosting

The full human guide is `docs/DEPLOY.md`; read it. This skill is the procedure for you.

## Rules

- Deploying changes a live, public site. Confirm with the user before every deploy that is not
  the very first, and say what will change.
- Secrets (`deploy/deploy.env`, `deploy/.env.production`) are git-ignored. Never commit them,
  never print passwords back in full, never put them in other files.
- Never run `migrate:fresh`, `db:wipe` or `db:seed` against production. (The app also refuses:
  `DB::prohibitDestructiveCommands` in production, and the demo seeder exits there.)
- `composer test` must pass and everything must be committed before a deploy: `deploy/build.sh`
  builds only committed files.

## 1. Learn the hosting (ask the user; they can read most of it in their hosting panel)

1. Does the hosting give SSH access? -> `DEPLOY_METHOD=ssh` (better) or `ftp`.
2. Can the domain's document root be set to a folder of your choice? (cPanel: Domains; Plesk:
   Hosting settings.) Yes -> app in e.g. `/home/user/laravel`, document root
   `/home/user/laravel/public`, `DEPLOY_PUBLIC_PATH` empty. No -> app outside the web root,
   `DEPLOY_PUBLIC_PATH=/home/user/public_html` (the scripts copy `public/` there and write an
   `index.php` that points back).
3. PHP version: must be 8.4 or newer, with pdo_mysql, mbstring, intl, gd, zip, bcmath, fileinfo.
   Over SSH the PHP command may need a full path: find it with `ls /usr/local/bin/php*`,
   `ls /opt/cpanel/ea-php*/root/usr/bin/php`, or the panel's PHP selector.
4. A MySQL database and user created in the panel: name, user, password, host (usually localhost).
5. A mailbox for sending (SMTP host, port 465, user, password).
6. The domain, with HTTPS switched on (Let's Encrypt in the panel).

## 2. Prepare the two local files

- `deploy/deploy.env` from `deploy/deploy.env.example`.
- `deploy/.env.production` from `deploy/env.production.example`: `APP_KEY` from
  `php artisan key:generate --show`, `APP_URL` with https, database, mail, site and shop
  settings. For FTP also `DEPLOY_HOOK_TOKEN` (`php -r 'echo bin2hex(random_bytes(24)), PHP_EOL;'`),
  the same value in both files.

## 3. Deploy

- SSH: `deploy/deploy-ssh.sh --dry-run` first, then `deploy/deploy-ssh.sh`. The first run
  uploads `.env` itself.
- FTP: needs `lftp`. Upload `deploy/.env.production` as `.env` into `DEPLOY_FTP_PATH` first
  (FTP client or the panel's file manager), then `deploy/deploy-ftp.sh --dry-run`,
  then `deploy/deploy-ftp.sh`. Migrations run through the token-protected `/deploy/hook`.
- No tools at all: `deploy/build.sh` makes `build/release.zip`; the user uploads and extracts
  it in the panel's file manager. Then the after-deploy steps of `docs/DEPLOY.md` by hand.

Each script ends by checking `https://<site>/up`.

## 4. Once, after the first deploy

1. First administrator: over SSH `php artisan app:make-admin owner@their-domain`; FTP-only: the
   owner registers on the site, then in phpMyAdmin
   `UPDATE users SET is_admin = 1 WHERE email = '...';`
2. Cron job in the panel, every minute:
   `/path/to/php /home/user/laravel/artisan schedule:run >> /dev/null 2>&1`.
   Without it no email goes out (emails are queued).
3. Stripe (if used): in the Stripe dashboard add the webhook
   `https://<site>/stripe/webhook` for `checkout.session.completed`, and put its signing secret
   in `STRIPE_WEBHOOK_SECRET`; then deploy again (or edit `.env` and run `php artisan optimize`).
4. Check: home page, a product, the contact form (does the email arrive within a minute or
   two?), log in, `/admin`.

## 5. When something is wrong

Look at `storage/logs/laravel-*.log` on the server first (over SSH: `tail -n 50`). The common
causes and fixes are in the Troubleshooting part of `docs/DEPLOY.md`: 500 error with an empty
log (folder permissions, PHP version), "No application encryption key", "Vite manifest not
found" (public files not where the domain points), pictures not showing (storage link), emails
not sent (cron missing or SMTP settings), changes to `.env` not taking effect (`php artisan optimize`).
