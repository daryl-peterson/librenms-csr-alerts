<?php

namespace DRP\CsrAlerts;

use Illuminate\Console\Events\CommandFinished;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;

final class AfterCoreMigration
{
    public function __construct(private PluginManagerInterface $plugins)
    {
    }

    public function handle(CommandFinished $event): void
    {
        // LibreNMS daily.sh runs an unscoped, forced, non-interactive migration.
        if ($event->command !== 'migrate' || $event->exitCode !== 0
            || ! $event->input->hasParameterOption('--force')
            || ! $event->input->hasParameterOption(['--no-interaction', '-n'])
            || $event->input->hasParameterOption(['--pretend', '--path', '--database', '--realpath', '--schema-path'])
            || ! $this->plugins->pluginEnabled(PluginProvider::NAME)) {
            return;
        }

        try {
            $status = OutageDatabase::upgrade();
            if ($status !== OutageDatabase::Ready) {
                $event->output->writeln('CSR Alerts: ' . $status->value);
            }
        } catch (\Throwable $error) {
            report($error);
            $event->output->writeln('CSR Alerts database upgrade failed. Check LibreNMS logs.');
        }
    }
}
