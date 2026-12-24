<?php

namespace DRP\CsrAlerts;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

final class UpgradeCommand extends Command
{
    protected $signature = 'csr-alerts:upgrade';
    protected $description = 'Update CSR Alerts from Packagist and apply its pending migrations';

    public function handle(): int
    {
        $package = 'daryl-peterson/librenms-csr-alerts';
        $directory = "vendor/$package";
        if (is_link(base_path($directory))) {
            $this->error('Local checkout detected. Update the checkout and follow the local migration instructions.');

            return self::FAILURE;
        }

        // Reload the newly installed provider, routes and migrations in fresh processes.
        foreach ([
            ['plugin:add', $package, '^' . PluginProvider::VERSION],
            ['route:clear'],
            ['csr-alerts:migrate'],
        ] as $args) {
            $result = Process::path(base_path())->timeout(900)->run(
                [PHP_BINARY, 'lnms', ...$args, '--no-interaction'],
                fn ($type, $text) => $this->output->write($text)
            );
            if ($result->failed()) {
                $this->error($result->exitCode() === 75 ? 'Migration lock busy. Retry later.' : "CSR Alerts upgrade stopped at $args[0].");

                return self::FAILURE;
            }
        }

        return self::SUCCESS;
    }
}
