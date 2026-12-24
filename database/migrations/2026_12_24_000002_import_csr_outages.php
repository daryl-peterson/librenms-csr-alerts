<?php

use DRP\CsrAlerts\OutageDatabase;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    protected $connection = OutageDatabase::CONNECTION;

    public function up(): void
    {
        $source = DB::connection(config('csr-alerts.source'));
        if (! $source->getSchemaBuilder()->hasTable('csr_outages')) {
            return;
        }

        $target = DB::connection(OutageDatabase::CONNECTION);
        $target->transaction(function () use ($source, $target) {
            $source->table('csr_outages')->select([
                'id', 'area', 'severity', 'message', 'starts_at', 'estimated_end',
                'resolved_at', 'updated_by', 'revision', 'created_at', 'updated_at',
            ])->chunkById(250, function ($rows) use ($target) {
                foreach ($rows as $row) {
                    $existing = $target->table('csr_outages')->find($row->id);
                    if ($existing && $existing != $row) {
                        throw new RuntimeException('Conflicting CSR outage IDs. Review both databases before retrying.');
                    }
                    if (! $existing) {
                        $target->table('csr_outages')->insert((array) $row);
                    }
                }
            });
        });
    }

    public function down(): void
    {
        // The source is retained. Do not delete operational records on rollback.
    }
};
