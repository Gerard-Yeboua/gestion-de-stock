<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AlertService;

class CleanOldAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:clean-alerts {--days=30 : Nombre de jours à conserver}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les anciennes alertes résolues';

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
        $days = $this->option('days');

        $this->info("🧹 Nettoyage des alertes résolues de plus de {$days} jours...");

        try {
            $deleted = $this->alertService->cleanOldAlerts($days);

            $this->info("✅ {$deleted} alerte(s) supprimée(s).");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors du nettoyage : ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
