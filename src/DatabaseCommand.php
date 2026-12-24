<?php

namespace DRP\CsrAlerts;

use Illuminate\Console\Command;

final class DatabaseCommand extends Command
{
    protected $signature = 'csr-alerts:migrate {--check : Check readiness without making changes}';
    protected $description = 'Check or upgrade CSR Alerts tables in the shared plugin database';

    public function handle(): int
    {
        $status = $this->option('check') ? OutageDatabase::status() : OutageDatabase::upgrade();
        $this->line($status->value);

        return $status === OutageDatabase::Ready ? self::SUCCESS : self::FAILURE;
    }
}
