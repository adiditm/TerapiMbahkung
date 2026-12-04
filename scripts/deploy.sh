#!/usr/bin/env bash
set -euo pipefail

TARGET="${1:-}"
SHIFT_ARG="${2:-}"
RUN_SEED="0"
CONFIRM_PROD="0"

for arg in "$@"; do
  case "$arg" in
    --seed) RUN_SEED="1" ;;
    --confirm-prod) CONFIRM_PROD="1" ;;
  esac
done

if [[ "$TARGET" != "dev" && "$TARGET" != "prod" ]]; then
  echo "Usage: bash scripts/deploy.sh <dev|prod> [--seed] [--confirm-prod]"
  exit 1
fi

if [[ "$TARGET" == "prod" && "$CONFIRM_PROD" != "1" ]]; then
  echo "Refusing prod deploy without --confirm-prod flag."
  exit 1
fi

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
cd "$PROJECT_DIR"

if [[ ! -f ".ftp.env" ]]; then
  echo "Missing .ftp.env in $PROJECT_DIR"
  exit 1
fi

set -a
source ".ftp.env"
set +a

if [[ "$TARGET" == "dev" ]]; then
  ENV_FILE="$DEV_ENV_FILE"
  REMOTE_APP_DIR="/home/term1887${DEV_APP_DIR}"
  REMOTE_PUBLIC_DIR="/home/term1887${DEV_PUBLIC_DIR}"
  FTP_PUBLIC_DIR="${DEV_PUBLIC_DIR}"
  APP_REL_FROM_PUBLIC="../../${DEV_APP_DIR#/}"
  SITE_URL="${DEV_URL}"
else
  ENV_FILE="$PROD_ENV_FILE"
  REMOTE_APP_DIR="/home/term1887${PROD_APP_DIR}"
  REMOTE_PUBLIC_DIR="/home/term1887${PROD_PUBLIC_DIR}"
  FTP_PUBLIC_DIR="${PROD_PUBLIC_DIR}"
  APP_REL_FROM_PUBLIC="../${PROD_APP_DIR#/}"
  SITE_URL="${PROD_URL}"
fi

if [[ ! -f "$ENV_FILE" ]]; then
  echo "Missing $ENV_FILE in $PROJECT_DIR"
  exit 1
fi

RAND_HEX="$(openssl rand -hex 6)"
DEPLOY_TOKEN="$(openssl rand -hex 20)"
DEPLOY_SCRIPT_NAME="_deploy_${RAND_HEX}.php"
BUNDLE_NAME="_bundle_${RAND_HEX}.zip"
STAGING_DIR="$(mktemp -d "/tmp/tm_deploy_${TARGET}.XXXXXX")"

cleanup() {
  rm -rf "$STAGING_DIR"
  lftp -u "${FTP_USER},${FTP_PASS}" -p "${FTP_PORT}" "ftp://${FTP_HOST}" -e "
    set net:timeout 8;
    set net:max-retries 1;
    set ssl:verify-certificate no;
    set ftp:ssl-allow yes;
    set ftp:ssl-protect-data no;
    set ftp:passive-mode true;
    rm -f ${FTP_PUBLIC_DIR}/${DEPLOY_SCRIPT_NAME};
    rm -f ${FTP_PUBLIC_DIR}/${BUNDLE_NAME};
    bye" >/dev/null 2>&1 || true
}
trap cleanup EXIT

echo "==> [1/5] Building frontend assets (Vite)..."
npm run build

echo "==> [2/5] Staging Laravel app & production vendor for PHP 8.4.28..."
mkdir -p "$STAGING_DIR/app" "$STAGING_DIR/public"

rsync -a \
  --exclude='.git' \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='tests' \
  --exclude='.ftp.env' \
  --exclude='.env' \
  --exclude='.env.*' \
  --exclude='database/*.sqlite*' \
  --exclude='storage/logs/*.log' \
  --exclude='storage/framework/cache/data/*' \
  --exclude='storage/framework/sessions/*' \
  --exclude='storage/framework/views/*' \
  --exclude='bootstrap/cache/*.php' \
  --exclude='scripts' \
  --exclude='public/build' \
  --exclude='public/hot' \
  "$PROJECT_DIR/" "$STAGING_DIR/app/"

mkdir -p \
  "$STAGING_DIR/app/storage/app/public" \
  "$STAGING_DIR/app/storage/app/cms" \
  "$STAGING_DIR/app/storage/framework/cache/data" \
  "$STAGING_DIR/app/storage/framework/sessions" \
  "$STAGING_DIR/app/storage/framework/views" \
  "$STAGING_DIR/app/storage/logs" \
  "$STAGING_DIR/app/bootstrap/cache"

cp "$PROJECT_DIR/$ENV_FILE" "$STAGING_DIR/app/.env"

(cd "$STAGING_DIR/app" && composer install --no-dev --optimize-autoloader --no-interaction --quiet)

echo "==> [3/5] Staging public docroot ($TARGET)..."
cp -R "$PROJECT_DIR/public/build" "$STAGING_DIR/public/build"
if [[ -d "$PROJECT_DIR/public/images" ]]; then
  cp -R "$PROJECT_DIR/public/images" "$STAGING_DIR/public/images"
fi
if [[ -f "$PROJECT_DIR/public/favicon.ico" ]]; then
  cp "$PROJECT_DIR/public/favicon.ico" "$STAGING_DIR/public/favicon.ico"
fi

cat <<EOF > "$STAGING_DIR/public/index.php"
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
define('LARAVEL_PUBLIC_PATH', __DIR__);

if (file_exists(\$maintenance = __DIR__.'/${APP_REL_FROM_PUBLIC}/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require __DIR__.'/${APP_REL_FROM_PUBLIC}/vendor/autoload.php';

/** @var Application \$app */
\$app = require_once __DIR__.'/${APP_REL_FROM_PUBLIC}/bootstrap/app.php';

\$app->handleRequest(Request::capture());
EOF

if [[ "$TARGET" == "dev" ]]; then
  cat <<'EOF' > "$STAGING_DIR/public/robots.txt"
User-agent: *
Disallow: /
EOF

  cat <<'EOF' > "$STAGING_DIR/public/.htaccess"
# Disable directory listing
Options -Indexes

# Prevent search engine indexing on Dev
<IfModule mod_headers.c>
    Header always set X-Robots-Tag "noindex, nofollow, noarchive"
</IfModule>

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Block access to /dev when requested from main domain or any non-dev host
    RewriteCond %{HTTP_HOST} !^dev\.terapimbahkung\.com(:[0-9]+)?$ [NC]
    RewriteRule ^ - [R=404,L]

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# BEGIN cPanel-generated php ini directives, do not edit
<IfModule php8_module>
   php_value error_log "/home/term1887/logs/php.error.log"
   php_flag log_errors On
</IfModule>
<IfModule lsapi_module>
   php_value error_log "/home/term1887/logs/php.error.log"
   php_flag log_errors On
</IfModule>
# END cPanel-generated php ini directives, do not edit
EOF
else
  cat <<'EOF' > "$STAGING_DIR/public/.htaccess"
Options -Indexes

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# BEGIN cPanel-generated php ini directives, do not edit
<IfModule php8_module>
   php_value error_log "/home/term1887/logs/php.error.log"
   php_flag log_errors On
</IfModule>
<IfModule lsapi_module>
   php_value error_log "/home/term1887/logs/php.error.log"
   php_flag log_errors On
</IfModule>
# END cPanel-generated php ini directives, do not edit
EOF
fi

echo "==> [4/5] Packing bundle, hashing SHA-256, and splitting into HTTPS chunks..."
(cd "$STAGING_DIR" && zip -rq "$STAGING_DIR/$BUNDLE_NAME" app public)
BUNDLE_SHA256="$(shasum -a 256 "$STAGING_DIR/$BUNDLE_NAME" | awk '{print $1}')"
mkdir -p "$STAGING_DIR/chunks"
split -b 1536000 "$STAGING_DIR/$BUNDLE_NAME" "$STAGING_DIR/chunks/part_"

php -f /dev/stdin -- "$DEPLOY_TOKEN" "$BUNDLE_NAME" "$REMOTE_APP_DIR" "$REMOTE_PUBLIC_DIR" "$RUN_SEED" "$STAGING_DIR/$DEPLOY_SCRIPT_NAME" <<'PHPEOF'
<?php
[$_, $token, $bundleName, $remoteAppDir, $remotePublicDir, $runSeed, $outPath] = $argv;

$tpl = <<<'PHP'
<?php
declare(strict_types=1);
@set_time_limit(300);
@ini_set('memory_limit', '512M');
header('Content-Type: application/json; charset=utf-8');

$expected = __TOKEN__;
if (!hash_equals($expected, (string)($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? ''))) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Not found']);
    exit;
}

$bundlePath = __DIR__ . '/' . __BUNDLE__;
$appDir = __APP_DIR__;
$publicDir = __PUBLIC_DIR__;
$runSeed = __RUN_SEED__;
$action = (string)($_GET['action'] ?? '');

if ($action === 'chunk') {
    $seq = (int)($_GET['seq'] ?? -1);
    if ($seq < 0) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid chunk seq']);
        exit;
    }
    $data = file_get_contents('php://input');
    if ($data === false) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Failed reading chunk body']);
        exit;
    }
    $fp = fopen($bundlePath, $seq === 0 ? 'wb' : 'ab');
    if ($fp === false) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed opening bundle target']);
        exit;
    }
    $written = fwrite($fp, $data);
    fclose($fp);
    echo json_encode(['ok' => true, 'seq' => $seq, 'written' => $written]);
    exit;
}

if ($action !== 'apply') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid action']);
    exit;
}

$extractTmp = sys_get_temp_dir() . '/tm_extract_' . bin2hex(random_bytes(4));

function rrmdir(string $dir): void {
    if (!is_dir($dir)) return;
    $items = scandir($dir);
    if ($items === false) return;
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $p = $dir . '/' . $item;
        if (is_dir($p) && !is_link($p)) {
            rrmdir($p);
        } else {
            @unlink($p);
        }
    }
    @rmdir($dir);
}

function copyTree(string $src, string $dst, array $preserveDirs = [], bool $cleanExtras = false): void {
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $srcItems = array_diff(scandir($src) ?: [], ['.', '..']);
    if ($cleanExtras && is_dir($dst)) {
        foreach (array_diff(scandir($dst) ?: [], ['.', '..']) as $existing) {
            if (in_array($existing, $preserveDirs, true)) continue;
            if (!in_array($existing, $srcItems, true)) {
                $target = $dst . '/' . $existing;
                if (is_dir($target) && !is_link($target)) {
                    rrmdir($target);
                } else {
                    @unlink($target);
                }
            }
        }
    }
    foreach ($srcItems as $item) {
        $s = $src . '/' . $item;
        $d = $dst . '/' . $item;
        if (is_dir($s)) {
            if (in_array($item, $preserveDirs, true) && is_dir($d)) {
                copyTree($s, $d, [], false);
            } else {
                copyTree($s, $d, [], $cleanExtras);
            }
        } else {
            copy($s, $d);
        }
    }
}

$report = ['ok' => false, 'steps' => []];

try {
    $expectedSha = strtolower(trim((string)($_GET['sha256'] ?? '')));
    if (!is_file($bundlePath)) {
        throw new RuntimeException('Uploaded bundle zip missing');
    }
    $actualSha = strtolower((string)hash_file('sha256', $bundlePath));
    if ($expectedSha === '' || !hash_equals($expectedSha, $actualSha)) {
        throw new RuntimeException("Bundle SHA-256 mismatch (expected {$expectedSha}, got {$actualSha})");
    }
    $report['steps'][] = 'sha256_verified';

    if (!class_exists('ZipArchive')) {
        throw new RuntimeException('ZipArchive extension missing');
    }
    $zip = new ZipArchive();
    if ($zip->open($bundlePath) !== true) {
        throw new RuntimeException('Cannot open bundle zip');
    }
    mkdir($extractTmp, 0755, true);
    $zip->extractTo($extractTmp);
    $zip->close();
    if (!is_file($extractTmp . '/app/vendor/autoload.php')) {
        throw new RuntimeException('Extracted bundle is incomplete (missing vendor/autoload.php)');
    }
    $report['steps'][] = 'bundle_extracted';

    // 1. Deploy app outside public_html (preserve storage logs/uploads if any)
    copyTree($extractTmp . '/app', $appDir, ['storage'], true);
    foreach (['storage', 'storage/app', 'storage/app/public', 'storage/app/cms', 'storage/framework', 'storage/framework/cache', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $d) {
        $p = $appDir . '/' . $d;
        if (!is_dir($p)) @mkdir($p, 0775, true);
        @chmod($p, 0775);
    }
    $report['steps'][] = 'app_synced';

    // 2. Deploy public files (preserve .well-known, cgi-bin, php.ini, .user.ini, dev)
    $preservePublic = ['.well-known', 'cgi-bin', 'php.ini', '.user.ini', 'dev', basename(__FILE__), basename($bundlePath)];
    if (is_dir($publicDir . '/build')) {
        rrmdir($publicDir . '/build');
    }
    copyTree($extractTmp . '/public', $publicDir, $preservePublic, false);
    @unlink($publicDir . '/index.html');
    $report['steps'][] = 'public_synced';

    // 3. Boot Laravel Console Kernel & run migrations / caches
    define('LARAVEL_PUBLIC_PATH', $publicDir);
    require $appDir . '/vendor/autoload.php';
    $laravel = require $appDir . '/bootstrap/app.php';
    $kernel = $laravel->make(Illuminate\Contracts\Console\Kernel::class);

    $kernel->call('optimize:clear');
    $kernel->call('migrate', ['--force' => true]);
    $report['migrate_output'] = trim($kernel->output());

    if ($runSeed === '1') {
        $kernel->call('db:seed', ['--force' => true]);
        $report['seed_output'] = trim($kernel->output());
    }

    $kernel->call('config:cache');
    $kernel->call('route:cache');
    $kernel->call('view:cache');
    $report['steps'][] = 'artisan_migrated_and_cached';
    $report['ok'] = true;
} catch (Throwable $e) {
    http_response_code(500);
    $report['error'] = $e->getMessage();
    $report['trace'] = substr($e->getTraceAsString(), 0, 1200);
} finally {
    rrmdir($extractTmp);
    @unlink($bundlePath);
    @unlink(__FILE__);
}

echo json_encode($report, JSON_UNESCAPED_SLASHES);
PHP;

$code = str_replace(
    ['__TOKEN__', '__BUNDLE__', '__APP_DIR__', '__PUBLIC_DIR__', '__RUN_SEED__'],
    [
        var_export($token, true),
        var_export($bundleName, true),
        var_export($remoteAppDir, true),
        var_export($remotePublicDir, true),
        var_export($runSeed, true),
    ],
    $tpl
);
file_put_contents($outPath, $code);
PHPEOF

echo "==> [5/5] Uploading tiny deployer via FTPS, streaming HTTPS chunks, and applying on $SITE_URL..."
lftp -u "${FTP_USER},${FTP_PASS}" -p "${FTP_PORT}" "ftp://${FTP_HOST}" -e "
  set cmd:fail-exit yes;
  set net:timeout 15;
  set net:max-retries 2;
  set ssl:verify-certificate no;
  set ftp:ssl-allow yes;
  set ftp:ssl-protect-data no;
  set ftp:passive-mode true;
  put ${STAGING_DIR}/${DEPLOY_SCRIPT_NAME} -o ${FTP_PUBLIC_DIR}/${DEPLOY_SCRIPT_NAME};
  bye"

SEQ=0
TOTAL_CHUNKS=$(ls -1 "$STAGING_DIR"/chunks/part_* | wc -l | tr -d ' ')
for chunk in "$STAGING_DIR"/chunks/part_*; do
  echo "   -> Uploading chunk $((SEQ + 1))/${TOTAL_CHUNKS}..."
  curl -fsS --connect-timeout 15 --max-time 60 -X POST \
    -H "X-Deploy-Token: ${DEPLOY_TOKEN}" \
    -H "Content-Type: application/octet-stream" \
    --data-binary "@${chunk}" \
    "${SITE_URL}/${DEPLOY_SCRIPT_NAME}?action=chunk&seq=${SEQ}" >/dev/null
  SEQ=$((SEQ + 1))
done

RESP="$(curl -sS --connect-timeout 15 --max-time 180 -X POST -H "X-Deploy-Token: ${DEPLOY_TOKEN}" "${SITE_URL}/${DEPLOY_SCRIPT_NAME}?action=apply&sha256=${BUNDLE_SHA256}")"
echo "Remote deploy response: $RESP"

php -r '$d = json_decode($argv[1], true); if (!$d || empty($d["ok"])) { fwrite(STDERR, "Deploy failed!\n"); exit(1); }' "$RESP"
echo "==> Deploy to $TARGET ($SITE_URL) SUCCEEDED!"
