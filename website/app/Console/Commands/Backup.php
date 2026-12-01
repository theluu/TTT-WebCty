<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

#[Signature('app:backup {--keep=14 : Days of backups to keep}')]
#[Description('Dump the MySQL database and archive uploaded files (public + private CVs) into storage/backups')]
class Backup extends Command
{
    public function handle(): int
    {
        $dir = storage_path('backups');
        File::ensureDirectoryExists($dir, 0700);
        $stamp = now()->format('Ymd-His');
        $db = config('database.connections.'.config('database.default'));

        if ($db['driver'] === 'mysql') {
            $result = Process::env(['MYSQL_PWD' => (string) $db['password']])->timeout(1800)->run([
                'sh', '-c', sprintf(
                    'mysqldump --single-transaction --quick --routines --no-tablespaces -h %s -P %s -u %s %s | gzip > %s',
                    escapeshellarg($db['host']), escapeshellarg((string) $db['port']), escapeshellarg($db['username']),
                    escapeshellarg($db['database']), escapeshellarg("$dir/db-$stamp.sql.gz")
                ),
            ]);
            if ($result->failed()) {
                $this->error('Database dump failed: '.$result->errorOutput());

                return self::FAILURE;
            }
        } else {
            File::copy($db['database'], "$dir/db-$stamp.sqlite");
        }

        $files = Process::timeout(1800)->path(storage_path('app'))->run(['tar', '-czf', "$dir/files-$stamp.tar.gz", 'public', 'private']);
        if ($files->failed()) {
            $this->error('File archive failed: '.$files->errorOutput());

            return self::FAILURE;
        }

        // Retention
        $cutoff = now()->subDays((int) $this->option('keep'))->getTimestamp();
        foreach (File::files($dir) as $file) {
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
            }
        }

        $this->info("Backup written to $dir ($stamp).");

        return self::SUCCESS;
    }
}
