<?php

namespace App\Console\Commands;

use App\Models\PendingRegistration;
use Illuminate\Console\Command;

class CleanExpiredPendingRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clean:expired-registrations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Elimina registros pendientes cuyos códigos de activación han expirado (más de 5 días)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $deleted = PendingRegistration::where('expires_at', '<', now())->delete();

        if ($deleted > 0) {
            $this->info("✓ Se eliminaron {$deleted} registro(s) pendiente(s) expirado(s).");
        } else {
            $this->info('No hay registros expirados para eliminar.');
        }

        return Command::SUCCESS;
    }
}
