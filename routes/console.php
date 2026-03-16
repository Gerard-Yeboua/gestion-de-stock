<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\NotificationService;
use App\Services\AlertService;
use App\Services\DashboardService;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your console based routes
| including scheduled tasks. These commands will be executed by the
| scheduler when it's time to run them.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
|--------------------------------------------------------------------------
| Tâches planifiées
|--------------------------------------------------------------------------
*/

// Vérifier les alertes de stock toutes les heures
Schedule::command('stock:check-alerts')
    ->hourly()
    ->description('Vérifier les produits en alerte de stock')
    ->emailOutputOnFailure(config('mail.admin_email', 'admin@example.com'));

// Envoyer le rapport journalier à 18h
Schedule::command('stock:send-daily-report')
    ->dailyAt('18:00')
    ->description('Envoyer le rapport journalier aux gestionnaires')
    ->timezone('Africa/Abidjan')
    ->emailOutputOnFailure(config('mail.admin_email', 'admin@example.com'));

// Nettoyer les anciennes alertes résolues chaque dimanche à 2h du matin
Schedule::command('stock:clean-alerts --days=30')
    ->weekly()
    ->sundays()
    ->at('02:00')
    ->description('Nettoyer les alertes résolues de plus de 30 jours');

// Vider le cache du dashboard tous les jours à 1h du matin
Schedule::command('stock:clear-cache')
    ->daily()
    ->at('01:00')
    ->description('Vider le cache du tableau de bord');

// Vérifier les expirations proches tous les jours à 8h du matin
Schedule::call(function () {
    $alertService = app(AlertService::class);

    // Vérifier les produits qui expirent dans les 30 prochains jours
    $products = \App\Models\Product::all();
    foreach ($products as $product) {
        $alertService->checkExpiration($product, 30);
    }
})->dailyAt('08:00')
    ->description('Vérifier les dates d\'expiration proches');

// Backup de la base de données tous les jours à 3h du matin (optionnel)
// Nécessite spatie/laravel-backup
/*
Schedule::command('backup:run')
    ->daily()
    ->at('03:00')
    ->description('Sauvegarder la base de données');
*/

// Générer des statistiques hebdomadaires tous les lundis à 9h
Schedule::call(function () {
    $dashboardService = app(DashboardService::class);

    // Vider le cache pour forcer le recalcul des stats
    $dashboardService->clearDashboardCache();

    Log::info('Statistiques hebdomadaires régénérées');
})->weekly()
    ->mondays()
    ->at('09:00')
    ->description('Régénérer les statistiques hebdomadaires');

// Vérifier les stocks critiques et envoyer des SMS d'alerte (si activé)
// Toutes les 4 heures pendant les heures ouvrables (8h-20h)
Schedule::call(function () {
    $notificationService = app(NotificationService::class);

    // Obtenir les produits en rupture critique
    $criticalProducts = \App\Models\Product::outOfStock()->get();

    foreach ($criticalProducts as $product) {
        $notificationService->notifyCriticalStockBySms($product);
    }
})->cron('0 8-20/4 * * *')
    ->description('Vérifier les stocks critiques (toutes les 4h de 8h à 20h)')
    ->when(function () {
        // Seulement si les SMS sont activés
        return config('settings.enable_sms_alerts', false);
    });
