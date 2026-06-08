<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the MySQL database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $db = config('database.connections.mysql');

        $host     = $db['host'];
        $port     = $db['port'] ?? 3306;
        $database = $db['database'];
        $username = $db['username'];
        $password = $db['password'];

        $backupDir = storage_path('app/backups');

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $timestamp  = date('Y-m-d_H-i-s');
        $filename   = "db_backup_{$timestamp}.sql";
        $filepath   = "{$backupDir}/{$filename}";

        $passwordArg = $password !== '' ? "-p" . escapeshellarg($password) : '';

        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s %s %s > %s 2>&1',
            escapeshellarg($host),
            escapeshellarg((string) $port),
            escapeshellarg($username),
            $passwordArg,
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            $errorDetail = implode("\n", $output);
            Log::error("Database backup failed. Exit code: {$returnCode}. Detail: {$errorDetail}");
            $this->error("Backup failed. See Laravel log for details.");
            return Command::FAILURE;
        }

        Log::info("Database backup succeeded: {$filepath}");
        $this->info("Backup saved to: {$filepath}");

        // Keep only the last 7 backups; delete older ones.
        $backups = glob("{$backupDir}/db_backup_*.sql");

        if ($backups !== false && count($backups) > 7) {
            // Sort ascending by filename (timestamp embedded), oldest first.
            sort($backups);

            $toDelete = array_slice($backups, 0, count($backups) - 7);

            foreach ($toDelete as $oldBackup) {
                if (unlink($oldBackup)) {
                    Log::info("Old backup deleted: {$oldBackup}");
                    $this->line("Deleted old backup: {$oldBackup}");
                } else {
                    Log::warning("Could not delete old backup: {$oldBackup}");
                }
            }
        }

        return Command::SUCCESS;
    }
}
