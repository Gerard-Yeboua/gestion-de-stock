<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DashboardService;

class ClearDashboardCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:clear-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vider le cache du tableau de bord';

    protected $dashboardService;

    /**
     * Create a new command instance.
     */
    public function __construct(DashboardService $dashboardService)
    {
        parent::__construct();
        $this->dashboardService = $dashboardService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🗑️  Nettoyage du cache...');

        try {
            $this->dashboardService->clearDashboardCache();

            $this->info('✅ Cache vidé avec succès.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors du nettoyage : ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
