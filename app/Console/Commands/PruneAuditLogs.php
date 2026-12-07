<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class PruneAuditLogs extends Command
{
    protected $signature = 'audit:prune';

    protected $description = 'Eliminar auditorías con más de 27 horas';

    public function handle(): int
    {
        $deleted = AuditLog::query()
            ->where('created_at', '<', now()->subHours(27))
            ->delete();

        $this->info("Registros eliminados: {$deleted}");

        return self::SUCCESS;
    }
}
