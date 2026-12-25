#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
LOCAL_APP_DIR="$(cd -- "${SCRIPT_DIR}/.." && pwd)"
SYNC_CONFIG="${LOCAL_APP_DIR}/.env.sync.local"

if [[ ! -f "$SYNC_CONFIG" ]]; then
    echo "Missing ${SYNC_CONFIG}. Copy .env.sync.example to .env.sync.local and fill it in." >&2
    exit 1
fi

# shellcheck disable=SC1090
source "$SYNC_CONFIG"

: "${PROD_USER:?Set PROD_USER in .env.sync.local}"
: "${PROD_HOST:?Set PROD_HOST in .env.sync.local}"
: "${PROD_APP_DIR:?Set PROD_APP_DIR in .env.sync.local}"

TMP_JSON="$(mktemp /tmp/teamleadrules_prod.XXXXXX.json)"
cleanup() {
    rm -f "$TMP_JSON"
}
trap cleanup EXIT

echo "1/4 Exporting production tables as JSON..."
ssh "${PROD_USER}@${PROD_HOST}" bash -s -- "$PROD_APP_DIR" > "$TMP_JSON" <<'REMOTE'
set -euo pipefail
cd "$1"
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$skip = ["migrations", "cache", "cache_locks", "jobs", "job_batches", "failed_jobs", "sessions"];
$data = [];

foreach (Schema::getTableListing(schemaQualified: false) as $table) {
    if (in_array($table, $skip, true)) {
        continue;
    }
    $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
}

echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
'
REMOTE

if [[ ! -s "$TMP_JSON" ]]; then
    echo "Error: Exported JSON is empty. Aborting before touching local SQLite." >&2
    exit 1
fi

echo "2/4 Syncing uploaded rule images..."
mkdir -p "${LOCAL_APP_DIR}/storage/app/public/rules"
rsync -avz \
    "${PROD_USER}@${PROD_HOST}:${PROD_APP_DIR}/storage/app/public/rules/" \
    "${LOCAL_APP_DIR}/storage/app/public/rules/"

echo "3/4 Importing data into local SQLite via Sail..."
cd "$LOCAL_APP_DIR"
./vendor/bin/sail artisan migrate --force
./vendor/bin/sail exec -T laravel.test php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$payload = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);

Schema::disableForeignKeyConstraints();
try {
    foreach ($payload as $table => $rows) {
        if (!Schema::hasTable($table)) {
            continue;
        }
        DB::table($table)->truncate();
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table($table)->insert($chunk);
        }
    }
} finally {
    Schema::enableForeignKeyConstraints();
}
' < "$TMP_JSON"

echo "4/4 Clearing Laravel caches, checking storage link, and restarting Sail web..."
./vendor/bin/sail artisan optimize:clear
[[ -L public/storage ]] || ./vendor/bin/sail artisan storage:link
./vendor/bin/sail restart laravel.test

echo "Done. Prod synced to local SQLite."
