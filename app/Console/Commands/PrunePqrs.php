<?php

namespace App\Console\Commands;

use App\Models\Pqrs;
use Illuminate\Console\Command;

class PrunePqrs extends Command
{
    protected $signature = 'pqrs:prune';

    protected $description = 'Eliminar PQRS con estado distinto a pendiente y más de 24 horas';

    public function handle(): int
    {
        $deleted = Pqrs::query()
            ->where('status', '!=', 'pendiente')
            ->whereNotNull('status_changed_at')
            ->where('status_changed_at', '<', now()->subHours(24))
            ->delete();

        $this->info("Registros eliminados: {$deleted}");

        return self::SUCCESS;
    }
}
