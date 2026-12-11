#!/usr/bin/env bash
#
# Deploys to hosting with SSH access:
#   build -> upload with rsync -> migrate, cache, restart the queue -> check the site.
#
#   deploy/deploy-ssh.sh             build and deploy
#   deploy/deploy-ssh.sh --no-build  deploy the existing build/release
#   deploy/deploy-ssh.sh --dry-run   show what would be uploaded, change nothing
#
# The server's .env, storage/ (uploads, logs, sessions) and public/storage
# are never overwritten. See docs/DEPLOY.md.
#
set -euo pipefail
. "$(dirname "$0")/lib.sh"

BUILD=1
DRY=""
for arg in "$@"; do
    case "$arg" in
        --no-build) BUILD=0 ;;
        --dry-run) DRY="--dry-run" ;;
        *) die "unknown option $arg" ;;
    esac
done

load_config
require DEPLOY_SSH_HOST DEPLOY_SSH_USER DEPLOY_PATH DEPLOY_SITE_URL
PORT="${DEPLOY_SSH_PORT:-22}"
PHP="${DEPLOY_PHP:-php}"
TARGET="$DEPLOY_SSH_USER@$DEPLOY_SSH_HOST"
SSH=(ssh -p "$PORT" "$TARGET")

remote() { "${SSH[@]}" "cd '$DEPLOY_PATH' && $*"; }

[ "$BUILD" = 1 ] && "$ROOT/deploy/build.sh"
[ -d "$RELEASE" ] || die "no build/release. Run deploy/build.sh first."

echo "==> Checking the server"
"${SSH[@]}" "mkdir -p '$DEPLOY_PATH' && $PHP -r 'exit(version_compare(PHP_VERSION, \"8.4.0\", \">=\") ? 0 : 1);'" \
    || die "the server's '$PHP' is older than PHP 8.4. Set DEPLOY_PHP to a newer one (docs/DEPLOY.md)."

if ! "${SSH[@]}" "test -f '$DEPLOY_PATH/.env'"; then
    if [ -f "$ROOT/deploy/.env.production" ] && [ -z "$DRY" ]; then
        echo "==> First deploy: uploading deploy/.env.production as .env"
        scp -P "$PORT" "$ROOT/deploy/.env.production" "$TARGET:$DEPLOY_PATH/.env"
        "${SSH[@]}" "chmod 600 '$DEPLOY_PATH/.env'"
    else
        die "the server has no $DEPLOY_PATH/.env. Fill in deploy/.env.production (from deploy/env.production.example) and run again."
    fi
fi

FIRST_DEPLOY=0
"${SSH[@]}" "test -f '$DEPLOY_PATH/artisan'" || FIRST_DEPLOY=1

if [ "$FIRST_DEPLOY" = 0 ] && [ -z "$DRY" ]; then
    echo "==> Maintenance mode on"
    remote "$PHP artisan down --retry=30" || true
fi

echo "==> Uploading the application"
rsync -az --delete $DRY -e "ssh -p $PORT" \
    --exclude '/.env' \
    --exclude '/storage/' \
    --exclude '/public/storage' \
    --exclude '/bootstrap/cache/*.php' \
    "$RELEASE/" "$TARGET:$DEPLOY_PATH/"

# storage/: create the folders, never delete or overwrite what is there.
rsync -az --ignore-existing $DRY -e "ssh -p $PORT" "$RELEASE/storage/" "$TARGET:$DEPLOY_PATH/storage/"

if [ -n "${DEPLOY_PUBLIC_PATH:-}" ]; then
    echo "==> Copying public files to $DEPLOY_PUBLIC_PATH"
    INDEX="$(mktemp)"
    make_public_index "$DEPLOY_PATH" "$INDEX"
    rsync -az $DRY -e "ssh -p $PORT" --exclude '/index.php' --exclude '/storage' "$RELEASE/public/" "$TARGET:$DEPLOY_PUBLIC_PATH/"
    [ -z "$DRY" ] && scp -q -P "$PORT" "$INDEX" "$TARGET:$DEPLOY_PUBLIC_PATH/index.php"
    rm -f "$INDEX"
fi

if [ -n "$DRY" ]; then
    echo "Dry run: nothing was changed."
    exit 0
fi

echo "==> Running the after-deploy commands"
remote "chmod -R ug+rwX storage bootstrap/cache \
    && $PHP artisan migrate --force \
    && $PHP artisan storage:link --force \
    && $PHP artisan optimize:clear \
    && $PHP artisan optimize \
    && $PHP artisan queue:restart \
    && $PHP artisan up"

if [ -n "${DEPLOY_PUBLIC_PATH:-}" ]; then
    # Uploaded pictures are served from the web root's storage/ link.
    "${SSH[@]}" "ln -sfn '$DEPLOY_PATH/storage/app/public' '$DEPLOY_PUBLIC_PATH/storage'"
fi

if [ "$FIRST_DEPLOY" = 1 ]; then
    echo
    echo "First deploy done. Two more things, once:"
    echo "  1. Make yourself an administrator:"
    echo "       ssh -p $PORT $TARGET \"cd $DEPLOY_PATH && $PHP artisan app:make-admin you@example.com\""
    echo "  2. Add the cron job in the hosting panel (every minute):"
    echo "       $PHP $DEPLOY_PATH/artisan schedule:run >> /dev/null 2>&1"
    echo
fi

check_site
