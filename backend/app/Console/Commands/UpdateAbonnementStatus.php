<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Abonnement;
use Carbon\Carbon;

class UpdateAbonnementStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'abonnement:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'set abonnement to inactif after 30 day';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subDays(30);

        Abonnement::where('dateDernierPaiement', '<=', $cutoffDate)
            ->where('statut', '!=', 'inactif')
            ->update(['statut' => 'inactif']);

        $this->info('Abonnements mis à jour.');
    }
}
