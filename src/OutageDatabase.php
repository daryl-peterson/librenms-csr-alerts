<?php

namespace DRP\CsrAlerts;

use Illuminate\Database\Migrations\DatabaseMigrationRepository;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

enum OutageDatabase: string
{
    case Ready = 'CSR Alerts database is up to date.';
    case Pending = 'Database upgrade required';
    case Missing = 'Open Database authentication and enter the shared plugin database login.';
    case Unavailable = 'Cannot check the plugin database. Check the connection and database permissions.';
    case Inconsistent = 'The outage table and CSR Alerts migration history disagree. Check the installation and backups before proceeding.';
    case Busy = 'Another CSR Alerts migration is running. Try again shortly.';

    public const CONNECTION = 'csr_alerts';
    public const PATH = __DIR__ . '/../database/migrations';
    private const INITIAL = '2026_12_24_000001_create_csr_outages_table';

    private const COLUMNS = [
        'id', 'area', 'severity', 'message', 'starts_at', 'estimated_end',
        'resolved_at', 'updated_by', 'revision', 'created_at', 'updated_at',
    ];

    private static function migrator(): Migrator
    {
        $repository = new DatabaseMigrationRepository(app('db'), 'csr_alerts_migrations');
        $repository->setSource(self::CONNECTION);

        return new Migrator($repository, app('db'), app('files'), app('events'));
    }

    public static function status(): self
    {
        $db = config('database.connections.' . self::CONNECTION);
        if (empty($db['database']) || ($db['driver'] !== 'sqlite' && (empty($db['username'])
            || strcasecmp($db['database'], DB::connection()->getDatabaseName()) === 0))) {
            return self::Missing;
        }

        try {
            $migrator = self::migrator();
            $files = array_keys($migrator->getMigrationFiles([self::PATH]));
            $ran = $migrator->repositoryExists() ? $migrator->getRepository()->getRan() : [];
            $schema = Schema::connection(self::CONNECTION);
            $exists = $schema->hasTable('csr_outages');
            if (! in_array(self::INITIAL, $files, true) || $exists !== in_array(self::INITIAL, $ran, true)
                || ($exists && ! $schema->hasColumns('csr_outages', self::COLUMNS))) {
                return self::Inconsistent;
            }

            return array_diff($files, $ran) ? self::Pending : self::Ready;
        } catch (Throwable) {
            return self::Unavailable;
        }
    }

    public static function upgrade(): self
    {
        $result = Cache::lock('csr-alerts:database-upgrade', 900)->get(function () {
            $status = self::status();
            if ($status !== self::Pending) {
                return $status;
            }
            $migrator = self::migrator();
            if (! $migrator->repositoryExists()) {
                $migrator->getRepository()->createRepository();
            }
            $migrator->usingConnection(self::CONNECTION, fn () => $migrator->run([self::PATH]));

            return self::status();
        });

        return $result ?: self::Busy;
    }
}
