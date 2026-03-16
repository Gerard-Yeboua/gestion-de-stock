<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AlertService;

class CheckStockAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:check-alerts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifier les produits en alerte de stock et créer les notifications';

    protected $alertService;

    /**
     * Create a new command instance.
     */
    public function __construct(AlertService $alertService)
    {
        parent::__construct();
        $this->alertService = $alertService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification des alertes de stock...');

        try {
            $alerts = $this->alertService->checkAllProducts();

            if (count($alerts) > 0) {
                $this->warn('⚠️  ' . count($alerts) . ' alerte(s) créée(s).');

                // Afficher un résumé
                $rupture = collect($alerts)->where('type_alerte', 'rupture')->count();
                $minimum = collect($alerts)->where('type_alerte', 'stock_minimum')->count();
                $expiration = collect($alerts)->where('type_alerte', 'expiration')->count();

                $this->table(
                    ['Type', 'Nombre'],
                    [
                        ['Rupture de stock', $rupture],
                        ['Stock minimum', $minimum],
                        ['Expiration proche', $expiration],
                    ]
                );
            } else {
                $this->info('✅ Aucune nouvelle alerte.');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la vérification : ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
