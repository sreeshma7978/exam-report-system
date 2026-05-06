<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

class ImportSqlDump extends Command
{
    protected $signature = 'db:import-sql
        {path=/home/user/Downloads/test.sql : Absolute path to the SQL dump}
        {--database= : Database name to create/import into}
        {--fresh : Drop and recreate the database before import}
        {--migrate : Run Laravel migrations after import}
        {--sync-lookups : Sync placeholder users and exams after import}';

    protected $description = 'Create the local MySQL database and stream-import a large SQL dump without the mysql CLI.';

    public function handle(): int
    {
        $path = (string) $this->argument('path');

        if (! is_file($path) || ! is_readable($path)) {
            $this->error("SQL file is not readable: {$path}");

            return self::FAILURE;
        }

        $connection = Config::get('database.default');
        $config = Config::get("database.connections.{$connection}");

        if (! in_array($config['driver'] ?? null, ['mysql', 'mariadb'], true)) {
            $this->error('This importer supports mysql/mariadb connections only.');

            return self::FAILURE;
        }

        $database = (string) ($this->option('database') ?: $config['database']);
        $serverPdo = $this->pdo($config, null);

        if ($this->option('fresh')) {
            $this->warn("Dropping database {$database}.");
            $serverPdo->exec('DROP DATABASE IF EXISTS `'.str_replace('`', '``', $database).'`');
        }

        $serverPdo->exec('CREATE DATABASE IF NOT EXISTS `'.str_replace('`', '``', $database).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        $pdo = $this->pdo($config, $database);
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $pdo->exec('SET NAMES utf8mb4');
        $this->setSessionOption($pdo, 'SET SESSION max_allowed_packet=536870912');
        $this->setSessionOption($pdo, 'SET SESSION net_read_timeout=600');
        $this->setSessionOption($pdo, 'SET SESSION net_write_timeout=600');

        $this->info("Importing {$path} into {$database}...");

        $count = 0;
        $startedAt = microtime(true);

        try {
            foreach ($this->statements($path) as $statement) {
                $sql = $this->cleanStatement($statement);

                if ($sql === '') {
                    continue;
                }

                $pdo->exec($sql);
                $count++;

                if ($count % 100 === 0) {
                    $this->line("Imported {$count} statements...");
                }
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        } catch (Throwable $exception) {
            $this->error('Import failed after '.$count.' statements.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $seconds = round(microtime(true) - $startedAt, 2);
        $this->info("Imported {$count} statements in {$seconds}s.");

        Config::set("database.connections.{$connection}.database", $database);
        DB::purge($connection);

        if ($this->option('migrate')) {
            $this->line('Running migrations...');
            Artisan::call('migrate', ['--force' => true], $this->output);
        }

        if ($this->option('sync-lookups')) {
            $this->line('Syncing report lookup data...');
            Artisan::call('reports:sync-lookups', [], $this->output);
        }

        return self::SUCCESS;
    }

    private function pdo(array $config, ?string $database): PDO
    {
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? '3306';
        $charset = $config['charset'] ?? 'utf8mb4';
        $socket = $config['unix_socket'] ?? '';
        $databasePart = $database ? ";dbname={$database}" : '';
        $hostPart = $socket ? "unix_socket={$socket}" : "host={$host};port={$port}";

        return new PDO(
            "mysql:{$hostPart}{$databasePart};charset={$charset}",
            (string) ($config['username'] ?? ''),
            (string) ($config['password'] ?? ''),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
            ],
        );
    }

    private function setSessionOption(PDO $pdo, string $sql): void
    {
        try {
            $pdo->exec($sql);
        } catch (Throwable) {
            // Some MySQL builds expose these as GLOBAL-only. Import can still
            // continue because the dump is split into normal-sized statements.
        }
    }

    private function statements(string $path): iterable
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return;
        }

        $statement = '';
        $quote = null;
        $escaped = false;

        while (! feof($handle)) {
            $chunk = fread($handle, 1024 * 1024);

            if ($chunk === false) {
                break;
            }

            $length = strlen($chunk);

            for ($i = 0; $i < $length; $i++) {
                $char = $chunk[$i];
                $statement .= $char;

                if ($quote !== null) {
                    if ($escaped) {
                        $escaped = false;
                        continue;
                    }

                    if ($char === '\\') {
                        $escaped = true;
                        continue;
                    }

                    if ($char === $quote) {
                        $quote = null;
                    }

                    continue;
                }

                if ($char === "'" || $char === '"' || $char === '`') {
                    $quote = $char;
                    continue;
                }

                if ($char === ';') {
                    yield $statement;
                    $statement = '';
                }
            }
        }

        fclose($handle);

        if (trim($statement) !== '') {
            yield $statement;
        }
    }

    private function cleanStatement(string $statement): string
    {
        $lines = preg_split('/\R/', $statement) ?: [];
        $clean = [];

        foreach ($lines as $line) {
            $trimmed = ltrim($line);

            if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (str_starts_with($trimmed, '/*!') || str_starts_with($trimmed, '/*')) {
                continue;
            }

            $clean[] = $line;
        }

        return trim(implode("\n", $clean));
    }
}
