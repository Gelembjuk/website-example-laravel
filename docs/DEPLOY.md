# Putting the site online

This site runs on ordinary **shared hosting with PHP and MySQL**: the cheap kind most hosting
companies sell, with a control panel such as cPanel, Plesk, DirectAdmin or hPanel. You do not
need a server of your own, Docker or Node.js on the server.

If you work with Claude Code, say "deploy the site" and it follows the `deploy-to-shared-hosting`
skill, asking you for the details below.

## What the hosting must have

| Need | Where to look in the panel |
|---|---|
| **PHP 8.4 or newer** with pdo_mysql, mbstring, intl, gd, zip, bcmath, fileinfo | "PHP version" / "Select PHP version" |
| **A MySQL (or MariaDB) database** | "MySQL databases" |
| **Cron jobs** (a command every minute) | "Cron jobs" / "Scheduled tasks" |
| **HTTPS** | "SSL/TLS" / "Let's Encrypt" |
| SSH access (recommended, not required) | "SSH access" / "Terminal" |
| A mailbox to send email from | "Email accounts" |

## The two layouts

The safest layout keeps the application **outside** the folder the web serves, so that `.env`
and the code can never be downloaded:

```
/home/you/laravel/            <- the application (DEPLOY_PATH)
/home/you/laravel/public/     <- what the web should see
```

**A. The domain can point at a folder you choose** (most panels allow it: cPanel "Domains",
Plesk "Hosting settings", hPanel "Websites"): point the domain's *document root* at
`/home/you/laravel/public`. Leave `DEPLOY_PUBLIC_PATH` empty.

**B. The domain always shows `public_html`**: put the application in `/home/you/laravel` and set
`DEPLOY_PUBLIC_PATH=/home/you/public_html`. The deploy scripts copy the contents of `public/`
there and write an `index.php` that loads the application from `/home/you/laravel`
(see `deploy/public_html/index.php`).

Never upload the whole application *into* `public_html`.

## First deploy, step by step

### 1. In the hosting panel

1. Choose PHP 8.4+ for the domain.
2. Create a MySQL database and a user with all privileges on it. Write down the database name,
   user name and password. The host is usually `localhost`.
3. Switch on HTTPS for the domain.
4. Create a mailbox such as `hello@your-domain` for the site to send from. Note its SMTP server,
   port (465) and password.
5. If you can: switch on SSH, and point the domain at `/home/you/laravel/public` (layout A).

### 2. On your computer

```bash
cp deploy/deploy.env.example deploy/deploy.env              # how to reach the hosting
cp deploy/env.production.example deploy/.env.production     # the live site's settings
php artisan key:generate --show                             # paste into APP_KEY
```

Fill in both files. They are git-ignored: they hold passwords and must never be committed.

### 3. Deploy

Commit your work first: only committed files are deployed.

**With SSH** (needs `rsync` and `ssh`, present on macOS and Linux):

```bash
deploy/deploy-ssh.sh --dry-run    # shows what would be uploaded
deploy/deploy-ssh.sh              # builds, uploads, migrates, checks the site
```

The first run uploads `deploy/.env.production` as the server's `.env`.

**With FTP only** (needs `lftp`: `brew install lftp` on macOS):

1. Generate a token, put it in `DEPLOY_HOOK_TOKEN` in **both** files:
   `php -r 'echo bin2hex(random_bytes(24)), PHP_EOL;'`
2. For layout B, also set `DEPLOY_PATH` in `deploy/deploy.env` to the application's real path
   on the server (the panel's file manager shows it, e.g. `/home/you/laravel`).
3. Upload `deploy/.env.production` as `.env` into the application folder (`DEPLOY_FTP_PATH`)
   with an FTP client or the file manager.
4. Run:

```bash
deploy/deploy-ftp.sh --dry-run
deploy/deploy-ftp.sh
```

Without SSH, nobody can run `php artisan` on the server, so the script calls
`https://your-site/deploy/hook` with the token, and the site runs its own after-deploy commands
(migrations, caches). The hook is off when `DEPLOY_HOOK_TOKEN` is empty.

**With nothing but the panel's file manager**: run `deploy/build.sh`, upload
`build/release.zip`, extract it into the application folder, upload `.env`, and set the
token as above to run the hook once with
`curl -X POST -H "X-Deploy-Token: <token>" https://your-site/deploy/hook`.

### 4. Once, after the first deploy

1. **Make yourself an administrator.**
   With SSH: `cd ~/laravel && php artisan app:make-admin you@your-domain`.
   Without SSH: register on the site, confirm the email, then in phpMyAdmin run
   `UPDATE users SET is_admin = 1 WHERE email = 'you@your-domain';`
2. **Add the cron job** (every minute). In the panel's "Cron jobs":
   ```
   /usr/local/bin/php /home/you/laravel/artisan schedule:run >> /dev/null 2>&1
   ```
   Use the PHP path your hosting gives for 8.4. Without this job no email is sent: emails wait
   in a queue that the scheduler works through every minute.
3. **Stripe** (only if you take card payments): in the Stripe dashboard, Developers ->
   Webhooks, add `https://your-site/stripe/webhook` for the event `checkout.session.completed`.
   Put the signing secret (`whsec_...`) in `STRIPE_WEBHOOK_SECRET` and the secret key
   (`sk_live_...`) in `STRIPE_SECRET`, then deploy again.
4. **Check**: open the site, `/admin`, send yourself a message through the contact form.

## Every next deploy

Commit, then run the same script again. It puts the site in maintenance mode for a few seconds
(SSH), uploads only what changed, runs new migrations and refreshes the caches. The server's
`.env`, uploaded pictures and logs are never touched.

## On Windows

The deploy scripts are bash scripts that need `rsync` (SSH deploy) or `lftp` (FTP deploy).
Windows does not have them, not even in Git Bash. Two ways:

- **WSL (recommended).** In PowerShell as administrator: `wsl --install`, restart, open
  "Ubuntu". Inside it install the tools once:
  ```bash
  sudo apt update
  sudo apt install -y git rsync lftp zip unzip curl php8.4-cli php8.4-{mbstring,intl,gd,zip,bcmath,xml,curl,sqlite3,mysql}
  curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash - && sudo apt install -y nodejs
  curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
  ```
  (If `php8.4-cli` is not found, add the PHP repository first:
  `sudo add-apt-repository ppa:ondrej/php && sudo apt update`.)
  Then run the scripts from the project folder exactly as above. Simplest is to keep the project
  inside WSL (`~/my-site`) and run Claude Code there too.
- **Only the panel's file manager.** In Git Bash, `deploy/build.sh` works without extra tools
  and makes `build/release.zip`. Upload and extract it as described under
  "With nothing but the panel's file manager".

## Troubleshooting

Start with the log: `storage/logs/laravel-YYYY-MM-DD.log` in the application folder.

| What you see | Usual cause | Fix |
|---|---|---|
| 500 error, empty log | `storage/` or `bootstrap/cache/` not writable, or PHP older than 8.4 | Make both folders writable (755 or 775); choose PHP 8.4+ for the domain |
| "No application encryption key" | `APP_KEY` empty in the server's `.env` | `php artisan key:generate --show` locally, paste, deploy |
| "Vite manifest not found" | The domain does not point at the public files | Layout A: document root must end in `/public`. Layout B: check `DEPLOY_PUBLIC_PATH` |
| Page without styles, links to `http://` | `APP_URL` wrong, or the host terminates HTTPS in a proxy | Set `APP_URL=https://...`; if links are still `http`, add `$middleware->trustProxies(at: '*');` in `bootstrap/app.php` |
| Uploaded pictures do not show | The `storage` link is missing | SSH: `php artisan storage:link`; layout B: `ln -s /home/you/laravel/storage/app/public /home/you/public_html/storage`. Without symlinks, ask the hosting support to allow them |
| Emails never arrive | No cron job, or wrong SMTP settings | Add the cron job; check `MAIL_*`; the log shows SMTP errors |
| A change in `.env` does nothing | Configuration is cached | `php artisan optimize` (or deploy again) |
| "419 Page expired" on forms | Session cookie not kept | `SESSION_SECURE_COOKIE=true` needs HTTPS; check `APP_URL` and the domain |
| Deploy hook answers 404 | `DEPLOY_HOOK_TOKEN` empty or shorter than 32 characters in the server's `.env` | Set it, then `php artisan optimize` or re-upload `.env` |
