<?php
/**
 * Export the current content database (any Laravel connection) to a MySQL 8.4 SQL dump
 * that excludes accounts, sessions, cache, queues and visitor submissions.
 *
 * Usage (needs an empty MySQL 8.4 to build the schema in):
 *   EXPORT_MYSQL_HOST=127.0.0.1 EXPORT_MYSQL_PORT=3399 EXPORT_MYSQL_DB=ttt_export \
 *   EXPORT_MYSQL_USER=root EXPORT_MYSQL_PASSWORD=secret php scripts/export-content-db.php
 * then mysqldump that database to database/dump/ttt.sql (see README).
 */
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Private or transient data never goes into the dump.
const SKIP = [
    'migrations', 'users', 'sessions', 'password_reset_tokens', 'model_has_roles', 'model_has_permissions',
    'cache', 'cache_locks', 'queue_jobs', 'failed_jobs', 'job_batches',
    'contact_leads', 'job_applications', 'subscribers',
];

config(['database.connections.export' => array_merge(config('database.connections.mysql'), [
    'host' => getenv('EXPORT_MYSQL_HOST') ?: '127.0.0.1',
    'port' => getenv('EXPORT_MYSQL_PORT') ?: '3399',
    'database' => getenv('EXPORT_MYSQL_DB') ?: 'ttt_export',
    'username' => getenv('EXPORT_MYSQL_USER') ?: 'root',
    'password' => getenv('EXPORT_MYSQL_PASSWORD') ?: 'secret',
])]);

Artisan::call('migrate:fresh', ['--database' => 'export', '--force' => true]);
$src = DB::connection();
$dst = DB::connection('export');
$dst->statement('SET FOREIGN_KEY_CHECKS=0');
foreach (Schema::getTableListing(schemaQualified: false) as $table) {
    if (in_array($table, SKIP, true)) continue;
    $count = 0;
    $src->table($table)->orderByRaw('1')->chunk(200, function ($rows) use ($dst, $table, &$count) {
        $dst->table($table)->insert($rows->map(fn ($r) => (array) $r)->all());
        $count += $rows->count();
    });
    echo str_pad($table, 24).$count.PHP_EOL;
}
$dst->statement('SET FOREIGN_KEY_CHECKS=1');
