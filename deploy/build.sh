#!/usr/bin/env bash
#
# Builds a release of the committed code, ready to upload to the hosting:
#
#   build/release/       the files to upload (production Composer packages, built CSS/JS)
#   build/release.zip    the same, for uploading through a hosting panel's file manager
#
# Only COMMITTED files are built (git archive): commit before you deploy.
# Needs on this computer: git, PHP, Composer, Node.js/npm, zip.
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BUILD="$ROOT/build"
RELEASE="$BUILD/release"

cd "$ROOT"

if [ -n "$(git status --porcelain)" ]; then
    echo "Note: you have uncommitted changes. They are NOT in the build (only committed files are)."
fi

echo "==> Exporting $(git rev-parse --short HEAD)"
rm -rf "$RELEASE" "$BUILD/release.zip"
mkdir -p "$RELEASE"
git archive HEAD | tar -x -C "$RELEASE"
git rev-parse --short HEAD > "$RELEASE/REVISION"

cd "$RELEASE"

echo "==> Composer (production packages only)"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet

echo "==> Building CSS and JavaScript"
npm ci --no-audit --no-fund --loglevel=error
npm run build >/dev/null

echo "==> Removing what the server does not need"
rm -rf node_modules tests .github .ai .agents .claude .codex docs deploy \
       .editorconfig .gitattributes .gitignore .npmrc .mcp.json boost.json \
       phpunit.xml phpstan.neon pint.json vite.config.js package.json package-lock.json \
       CLAUDE.md AGENTS.md README.md database/database.sqlite
# storage/ and bootstrap/cache/ must exist and be writable, but start empty.
find storage -type f ! -name .gitignore -delete
find bootstrap/cache -type f ! -name .gitignore -delete

echo "==> Zipping"
cd "$BUILD"
zip -qr release.zip release

echo
echo "Built $(cat "$RELEASE/REVISION"): $RELEASE"
echo "        and $BUILD/release.zip ($(du -h release.zip | cut -f1))"
