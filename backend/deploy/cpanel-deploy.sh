#!/bin/bash
# Deploy cucikarpet.co on cPanel.
#
# Run by cPanel → Git Version Control → "Deploy HEAD Commit" (see /.cpanel.yml),
# or by hand over SSH:  bash ~/repositories/cucikarpet.co/backend/deploy/cpanel-deploy.sh
#
# Layout:
#   ~/repositories/cucikarpet.co   git clone (cPanel manages it; never edit files here)
#   ~/cucikarpet                   running Laravel app (.env, vendor/, storage/ live here)
#   ~/public_html  ->  ~/cucikarpet/public   (symlink, the site's document root)
#
# The repo and the running app are separate on purpose: cPanel only deploys from a
# clean clone, and the app writes files (.env, uploads, caches, php.ini) that would
# otherwise make the clone "dirty".
#
# Override with env vars if needed: APP_DIR, PHP_BIN, COMPOSER_BIN.
set -euo pipefail

REPO_BACKEND="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
APP="${APP_DIR:-$HOME/cucikarpet}"

say() { printf '\n==> %s\n' "$*"; }
die() { printf '\nERROR: %s\n' "$*" >&2; exit 1; }

# --- PHP 8.2+ ---------------------------------------------------------------
find_php() {
    local candidates=("${PHP_BIN:-}" /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php
        /opt/cpanel/ea-php82/root/usr/bin/php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php
        /opt/alt/php82/usr/bin/php /usr/local/bin/php "$(command -v php || true)")
    for p in "${candidates[@]}"; do
        if [ -n "$p" ] && [ -x "$p" ] && "$p" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' 2>/dev/null; then
            echo "$p"; return 0
        fi
    done
    return 1
}
PHP="$(find_php)" || die "PHP 8.2+ not found. Set it in cPanel → MultiPHP Manager, or run with PHP_BIN=/path/to/php."

# --- Composer ---------------------------------------------------------------
find_composer() {
    local candidates=("${COMPOSER_BIN:-}" "$(command -v composer || true)" /opt/cpanel/composer/bin/composer
        /usr/local/bin/composer "$HOME/bin/composer" "$HOME/composer.phar")
    for c in "${candidates[@]}"; do
        if [ -n "$c" ] && [ -f "$c" ]; then echo "$c"; return 0; fi
    done
    return 1
}
COMPOSER="$(find_composer)" || die "Composer not found. Install it in ~/composer.phar (see DEPLOY-CPANEL.md) or set COMPOSER_BIN."
composer() {
    # Run Composer with the same PHP 8.2+ binary, not whatever 'php' the shell finds.
    if head -c 200 "$COMPOSER" | grep -q -e 'php' -e '<?'; then "$PHP" "$COMPOSER" "$@"; else "$COMPOSER" "$@"; fi
}
artisan() { (cd "$APP" && "$PHP" artisan "$@"); }

say "PHP: $("$PHP" -r 'echo PHP_VERSION;') ($PHP)"
say "Copying code: $REPO_BACKEND -> $APP"
mkdir -p "$APP"
# cPanel's MultiPHP Manager writes the domain's PHP version into public/.htaccess.
# Keep that block, or every deploy would switch the site back to the server's default PHP.
CPANEL_PHP_BLOCK=""
if [ -f "$APP/public/.htaccess" ]; then
    CPANEL_PHP_BLOCK="$(sed -n '/BEGIN cPanel-generated handler/,/END cPanel-generated handler/p' "$APP/public/.htaccess")"
fi
# Protected from --delete: anything the server owns.
# (Pure PHP copy: many shared hosts have no rsync.)
"$PHP" "$REPO_BACKEND/deploy/sync.php" "$REPO_BACKEND" "$APP" --delete \
    --exclude='/.env' --exclude='/vendor' --exclude='/storage' --exclude='/node_modules' \
    --exclude='/public/storage' --exclude='/public/php.ini' --exclude='/public/.user.ini' \
    --exclude='/public/.well-known' --exclude='/public/cgi-bin' \
    --exclude='/bootstrap/cache/*.php' --exclude='/database/*.sqlite' \
    --exclude='/tests' --exclude='/deploy' --exclude='/.phpunit.result.cache'
if [ -n "$CPANEL_PHP_BLOCK" ]; then
    printf '\n%s\n' "$CPANEL_PHP_BLOCK" >> "$APP/public/.htaccess"
fi
# storage/: create the folders on first deploy, never touch uploads or logs afterwards.
"$PHP" "$REPO_BACKEND/deploy/sync.php" "$REPO_BACKEND/storage" "$APP/storage" --ignore-existing
cp "$REPO_BACKEND/storage/app/public/.htaccess" "$APP/storage/app/public/.htaccess"
chmod -R u+rwX "$APP/storage" "$APP/bootstrap/cache"

say "Installing PHP packages (composer install)"
# Laravel's package:discover forces colour codes; strip them so the cPanel log stays readable.
(cd "$APP" && composer install --no-dev --optimize-autoloader --no-interaction --no-progress --no-ansi 2>&1) \
    | sed -e "s/$(printf '\033')\[[0-9;]*m//g"

# --- First deploy: create .env and stop so it can be filled in ---------------
if [ ! -f "$APP/.env" ]; then
    cp "$APP/.env.example" "$APP/.env"
    chmod 600 "$APP/.env"
    artisan key:generate --force
    cat <<EOF

==> FIRST DEPLOY: $APP/.env has been created.
    1. Edit it in File Manager: DB_DATABASE, DB_USERNAME, DB_PASSWORD,
       RESEND_API_KEY, ADMIN_EMAIL, ADMIN_PASSWORD (see DEPLOY-CPANEL.md step 6).
    2. Click "Deploy HEAD Commit" again (or re-run this script).
EOF
    exit 0
fi
grep -q '^APP_KEY=base64:' "$APP/.env" || artisan key:generate --force

# --- Database, caches, storage ----------------------------------------------
WAS_UP=1
[ -f "$APP/storage/framework/down" ] && WAS_UP=0
if [ -f "$APP/bootstrap/cache/config.php" ] || [ -f "$APP/vendor/autoload.php" ]; then
    artisan down --retry=15 >/dev/null 2>&1 || true
fi
# Bring the site back up even if a step fails.
trap '[ "$WAS_UP" = 1 ] && artisan up >/dev/null 2>&1 || true' EXIT

artisan config:clear >/dev/null
say "Database migrations"
artisan migrate --force

if [ "$(artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1)" = "0" ]; then
    say "Empty database: seeding carpet prices, teams and the first admin"
    artisan db:seed --force
fi

[ -e "$APP/public/storage" ] || artisan storage:link

say "Rebuilding caches"
artisan optimize:clear >/dev/null
artisan optimize
artisan filament:optimize

say "Done. Live at $(grep '^APP_URL=' "$APP/.env" | cut -d= -f2-)"
cat <<EOF
    Cron (cPanel → Cron Jobs, once per minute) must be:
    * * * * * cd $APP && $PHP artisan schedule:run >> /dev/null 2>&1
EOF
