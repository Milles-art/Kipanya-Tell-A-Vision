<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class BackupDatabase extends Command
{
    protected $signature = 'kipanya:backup-database {--keep=7 : Number of backups to retain}';

    protected $description = 'Dump the MySQL database to storage/app/backups and prune old backups';

    public function handle(): int
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        if (($config['driver'] ?? null) !== 'mysql') {
            $this->error("Database backups are only configured for MySQL (current: {$connection}).");

            return self::FAILURE;
        }

        $directory = storage_path('app/backups');
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            $this->error("Could not create {$directory}.");

            return self::FAILURE;
        }

        $binary = env('KIPANYA_MYSQLDUMP_BIN', 'mysqldump');
        $file = $directory.'/kipanya-'.now()->format('Y-m-d_His').'.sql.gz';

        $command = sprintf(
            '%s --host=%s --port=%s --user=%s --single-transaction --quick %s | gzip > %s',
            escapeshellarg($binary),
            escapeshellarg((string) $config['host']),
            escapeshellarg((string) $config['port']),
            escapeshellarg((string) $config['username']),
            escapeshellarg((string) $config['database']),
            escapeshellarg($file),
        );

        $result = Process::env(['MYSQL_PWD' => (string) $config['password']])->timeout(600)->run($command);

        if ($result->failed()) {
            @unlink($file);
            $this->error('Backup failed: '.trim($result->errorOutput() ?: $result->output()));

            return self::FAILURE;
        }

        $this->info("Backup written: {$file}");

        $keep = max(1, (int) $this->option('keep'));
        $old = collect(glob($directory.'/kipanya-*.sql.gz'))->sortDesc()->slice($keep);
        $old->each(function (string $path): void {
            unlink($path);
            $this->line('Pruned: '.basename($path));
        });

        return self::SUCCESS;
    }
}
