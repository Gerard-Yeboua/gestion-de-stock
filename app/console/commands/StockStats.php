<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StockService;
use App\Services\AlertService;

class StockStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Afficher les statistiques du stock';

    protected $stockService;
    protected $alertService;

    /**
     * Create a new command instance.
     */
    public function __construct(StockService $stockService, AlertService $alertService)
    {
        parent::__construct();
        $this->stockService = $stockService;
        $this->alertService = $alertService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('📊 STATISTIQUES DU STOCK');
        $this->newLine();

        try {
            // Statistiques générales
            $stats = $this->stockService->getStockStatistics();

            $this->table(
                ['Indicateur', 'Valeur'],
                [
                    ['Nombre total de produits', number_format($stats['total_products'], 0, ',', ' ')],
                    ['Nombre total d\'articles', number_format($stats['total_items'], 0, ',', ' ')],
                    ['Valeur totale du stock', number_format($stats['total_stock_value'], 0, ',', ' ') . ' FCFA'],
                    ['Produits en stock bas', $stats['low_stock_count']],
                    ['Produits en rupture', $stats['out_of_stock_count']],
                ]
            );

            $this->newLine();

            // Statistiques des alertes
            $alertStats = $this->alertService->getAlertStatistics();

            $this->info('⚠️  ALERTES');
            $this->table(
                ['Type', 'Nombre'],
                [
                    ['Alertes non résolues', $alertStats['total_unresolved']],
                    ['Ruptures de stock', $alertStats['rupture_count']],
                    ['Stock minimum atteint', $alertStats['minimum_count']],
                    ['Expirations proches', $alertStats['expiration_count']],
                    ['Alertes aujourd\'hui', $alertStats['total_today']],
                    ['Alertes cette semaine', $alertStats['total_week']],
                ]
            );

            $this->newLine();

            // Produits en alerte
            $lowStockProducts = $this->stockService->getLowStockProducts();

            if ($lowStockProducts->count() > 0) {
                $this->warn('🚨 PRODUITS EN ALERTE (Top 5)');
                $data = [];
                foreach ($lowStockProducts->take(5) as $product) {
                    $data[] = [
                        $product->name,
                        $product->stock_actuel,
                        $product->stock_minimum,
                        $product->stock_actuel <= 0 ? 'RUPTURE' : 'ALERTE',
                    ];
                }
                $this->table(['Produit', 'Stock Actuel', 'Stock Minimum', 'Statut'], $data);
            } else {
                $this->info('✅ Aucun produit en alerte');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur : ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
