<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockAlert;
use App\Models\StockEntryDetail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AlertService
{
    /**
     * Vérifier tous les produits et créer des alertes si nécessaire
     */
    public function checkAllProducts()
    {
        $products = Product::all();
        $alerts = [];

        foreach ($products as $product) {
            // Vérifier le stock minimum
            $alert = $this->checkStockLevel($product);
            if ($alert) {
                $alerts[] = $alert;
            }

            // Vérifier les dates d'expiration
            $expirationAlerts = $this->checkExpiration($product);
            if (!empty($expirationAlerts)) {
                $alerts = array_merge($alerts, $expirationAlerts);
            }
        }

        // Envoyer les notifications si nécessaire
        if (!empty($alerts)) {
            $this->sendAlertNotifications($alerts);
        }

        return $alerts;
    }

    /**
     * Vérifier le niveau de stock d'un produit
     */
    public function checkStockLevel(Product $product)
    {
        // Éviter les doublons d'alertes non résolues
        $existingAlert = $product->stockAlerts()
            ->where('is_resolved', false)
            ->whereIn('type_alerte', ['rupture', 'stock_minimum'])
            ->first();

        if ($existingAlert) {
            return null;
        }

        if ($product->isOutOfStock()) {
            return StockAlert::create([
                'product_id' => $product->id,
                'type_alerte' => 'rupture',
                'message' => "RUPTURE DE STOCK: Le produit '{$product->name}' est en rupture de stock!",
                'is_resolved' => false,
            ]);
        } elseif ($product->isInAlert()) {
            return StockAlert::create([
                'product_id' => $product->id,
                'type_alerte' => 'stock_minimum',
                'message' => "ALERTE STOCK: Le produit '{$product->name}' a atteint le seuil minimum. Stock actuel: {$product->stock_actuel}, Minimum: {$product->stock_minimum}",
                'is_resolved' => false,
            ]);
        }

        return null;
    }

    /**
     * Vérifier les dates d'expiration
     */
    public function checkExpiration(Product $product, $daysThreshold = 30)
    {
        $alerts = [];

        // Récupérer les détails d'entrée avec dates d'expiration proches
        $expiringDetails = StockEntryDetail::where('product_id', $product->id)
            ->whereNotNull('date_expiration')
            ->where('date_expiration', '<=', now()->addDays($daysThreshold))
            ->where('date_expiration', '>=', now())
            ->get();

        foreach ($expiringDetails as $detail) {
            // Éviter les doublons
            $existingAlert = StockAlert::where('product_id', $product->id)
                ->where('type_alerte', 'expiration')
                ->where('is_resolved', false)
                ->first();

            if (!$existingAlert) {
                $daysRemaining = now()->diffInDays($detail->date_expiration);

                $alert = StockAlert::create([
                    'product_id' => $product->id,
                    'type_alerte' => 'expiration',
                    'message' => "EXPIRATION PROCHE: Le produit '{$product->name}' expire dans {$daysRemaining} jour(s) (Date: {$detail->date_expiration->format('d/m/Y')})",
                    'is_resolved' => false,
                ]);

                $alerts[] = $alert;
                break; // Une seule alerte par produit
            }
        }

        return $alerts;
    }

    /**
     * Résoudre une alerte
     */
    public function resolveAlert(StockAlert $alert)
    {
        $alert->is_resolved = true;
        $alert->save();

        return $alert;
    }

    /**
     * Résoudre toutes les alertes d'un produit
     */
    public function resolveProductAlerts(Product $product)
    {
        $product->stockAlerts()
            ->where('is_resolved', false)
            ->update(['is_resolved' => true]);
    }

    /**
     * Envoyer les notifications d'alerte
     */
    public function sendAlertNotifications($alerts)
    {
        try {
            // Configuration pour déterminer si l'envoi d'email est activé
            $emailEnabled = config('settings.enable_email_alerts', true);

            if (!$emailEnabled) {
                return;
            }

            // Grouper les alertes par type
            $groupedAlerts = collect($alerts)->groupBy('type_alerte');

            $summary = [
                'rupture' => $groupedAlerts->get('rupture', collect())->count(),
                'stock_minimum' => $groupedAlerts->get('stock_minimum', collect())->count(),
                'expiration' => $groupedAlerts->get('expiration', collect())->count(),
            ];

            // Log des alertes
            Log::info('Stock Alerts Generated', [
                'total' => count($alerts),
                'summary' => $summary,
            ]);

            // TODO: Implémenter l'envoi d'email réel
            // Mail::to('gestionnaire@example.com')->send(new StockAlertMail($alerts, $summary));

            // Pour l'instant, juste logger
            foreach ($alerts as $alert) {
                Log::warning("Stock Alert: {$alert->type_alerte} - {$alert->message}");
            }
        } catch (\Exception $e) {
            Log::error('Error sending stock alerts', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Obtenir les statistiques des alertes
     */
    public function getAlertStatistics()
    {
        return [
            'total_unresolved' => StockAlert::unresolved()->count(),
            'rupture_count' => StockAlert::unresolved()->rupture()->count(),
            'minimum_count' => StockAlert::unresolved()->stockMinimum()->count(),
            'expiration_count' => StockAlert::unresolved()->expiration()->count(),
            'total_today' => StockAlert::whereDate('created_at', now()->toDateString())->count(),
            'total_week' => StockAlert::recent()->count(),
        ];
    }

    /**
     * Nettoyer les anciennes alertes résolues
     */
    public function cleanOldAlerts($daysToKeep = 30)
    {
        $deleted = StockAlert::where('is_resolved', true)
            ->where('created_at', '<', now()->subDays($daysToKeep))
            ->delete();

        return $deleted;
    }
}
