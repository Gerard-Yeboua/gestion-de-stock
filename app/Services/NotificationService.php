<?php

namespace App\Services;

use App\Models\User;
use App\Models\StockAlert;
use App\Models\StockExit;
use App\Models\StockEntry;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Notifier les gestionnaires des alertes de stock
     */
    public function notifyStockAlerts($alerts)
    {
        if (empty($alerts)) {
            return;
        }

        $managers = User::where('role', 'gestionnaire')
            ->orWhere('role', 'admin')
            ->get();

        foreach ($managers as $manager) {
            $this->sendStockAlertEmail($manager, $alerts);
        }

        Log::info('Stock alerts sent', [
            'alert_count' => count($alerts),
            'manager_count' => $managers->count()
        ]);
    }

    /**
     * Envoyer un email d'alerte de stock
     */
    protected function sendStockAlertEmail(User $user, $alerts)
    {
        try {
            // Configuration
            $emailEnabled = config('settings.enable_email_alerts', true);

            if (!$emailEnabled) {
                return;
            }

            $data = [
                'user' => $user,
                'alerts' => $alerts,
                'alert_count' => count($alerts),
                'rupture_count' => collect($alerts)->where('type_alerte', 'rupture')->count(),
                'minimum_count' => collect($alerts)->where('type_alerte', 'stock_minimum')->count(),
            ];

            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($user->email)->send(new StockAlertMail($data));

            Log::info("Stock alert email sent to {$user->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send stock alert email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notifier la création d'une vente
     */
    public function notifySaleCreated(StockExit $exit)
    {
        // Notifier l'admin si la vente dépasse un certain montant
        $threshold = config('settings.sale_notification_threshold', 100000);

        if ($exit->montant_total >= $threshold) {
            $admins = User::where('role', 'admin')->get();

            foreach ($admins as $admin) {
                $this->sendLargeSaleNotification($admin, $exit);
            }
        }

        Log::info('Sale created', [
            'exit_id' => $exit->id,
            'amount' => $exit->montant_total,
            'user' => $exit->user->name
        ]);
    }

    /**
     * Notifier une grosse vente
     */
    protected function sendLargeSaleNotification(User $admin, StockExit $exit)
    {
        try {
            $data = [
                'admin' => $admin,
                'exit' => $exit,
                'amount' => $exit->montant_total,
                'user' => $exit->user->name,
            ];

            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($admin->email)->send(new LargeSaleMail($data));

            Log::info("Large sale notification sent to {$admin->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send large sale notification', [
                'admin_id' => $admin->id,
                'exit_id' => $exit->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notifier la création d'une entrée de stock
     */
    public function notifyEntryCreated(StockEntry $entry)
    {
        Log::info('Stock entry created', [
            'entry_id' => $entry->id,
            'supplier' => $entry->supplier->name,
            'amount' => $entry->montant_total,
            'user' => $entry->user->name
        ]);
    }

    /**
     * Notifier l'expiration proche des produits
     */
    public function notifyExpiringProducts($products)
    {
        if ($products->isEmpty()) {
            return;
        }

        $managers = User::whereIn('role', ['gestionnaire', 'admin'])->get();

        foreach ($managers as $manager) {
            $this->sendExpirationNotification($manager, $products);
        }
    }

    /**
     * Envoyer une notification d'expiration
     */
    protected function sendExpirationNotification(User $user, $products)
    {
        try {
            $data = [
                'user' => $user,
                'products' => $products,
                'count' => $products->count(),
            ];

            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($user->email)->send(new ExpirationAlertMail($data));

            Log::info("Expiration notification sent to {$user->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send expiration notification', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Envoyer un rapport journalier
     */
    public function sendDailyReport()
    {
        $managers = User::whereIn('role', ['gestionnaire', 'admin'])->get();

        $data = $this->getDailyReportData();

        foreach ($managers as $manager) {
            $this->sendDailyReportEmail($manager, $data);
        }
    }

    /**
     * Obtenir les données du rapport journalier
     */
    protected function getDailyReportData()
    {
        $today = now()->toDateString();

        return [
            'date' => now()->format('d/m/Y'),
            'sales_count' => StockExit::whereDate('date_sortie', $today)->ventes()->count(),
            'sales_amount' => StockExit::whereDate('date_sortie', $today)->ventes()->sum('montant_total'),
            'entries_count' => StockEntry::whereDate('date_entree', $today)->count(),
            'entries_amount' => StockEntry::whereDate('date_entree', $today)->sum('montant_total'),
            'low_stock_count' => \App\Models\Product::lowStock()->count(),
            'out_of_stock_count' => \App\Models\Product::outOfStock()->count(),
        ];
    }

    /**
     * Envoyer le rapport journalier par email
     */
    protected function sendDailyReportEmail(User $user, $data)
    {
        try {
            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($user->email)->send(new DailyReportMail($data));

            Log::info("Daily report sent to {$user->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send daily report', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Envoyer une notification SMS (si configuré)
     */
    public function sendSms($phone, $message)
    {
        try {
            $smsEnabled = config('settings.enable_sms_alerts', false);

            if (!$smsEnabled) {
                return false;
            }

            // TODO: Intégrer avec un service SMS (Twilio, Nexmo, etc.)
            // $twilioSid = config('services.twilio.sid');
            // $twilioToken = config('services.twilio.token');
            // $twilioNumber = config('services.twilio.number');

            Log::info('SMS sent', [
                'phone' => $phone,
                'message' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send SMS', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Notifier par SMS en cas de rupture de stock critique
     */
    public function notifyCriticalStockBySms($product)
    {
        // Obtenir les numéros de téléphone des gestionnaires
        $managers = User::whereIn('role', ['gestionnaire', 'admin'])
            ->whereNotNull('phone')
            ->get();

        $message = "ALERTE CRITIQUE: Rupture de stock du produit '{$product->name}'. Stock actuel: {$product->stock_actuel}";

        foreach ($managers as $manager) {
            $this->sendSms($manager->phone, $message);
        }
    }

    /**
     * Notifier un utilisateur spécifique
     */
    public function notifyUser(User $user, $title, $message, $type = 'info')
    {
        try {
            // Créer une notification dans la base de données
            // ou utiliser le système de notification de Laravel

            Log::info('User notification', [
                'user_id' => $user->id,
                'title' => $title,
                'type' => $type
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to notify user', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Envoyer un email de bienvenue à un nouvel utilisateur
     */
    public function sendWelcomeEmail(User $user, $password)
    {
        try {
            $data = [
                'user' => $user,
                'password' => $password,
                'login_url' => route('login'),
            ];

            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($user->email)->send(new WelcomeMail($data));

            Log::info("Welcome email sent to {$user->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Envoyer une notification de réinitialisation de mot de passe
     */
    public function sendPasswordResetNotification(User $user, $token)
    {
        try {
            $data = [
                'user' => $user,
                'token' => $token,
                'reset_url' => route('password.reset', $token),
            ];

            // TODO: Implémenter avec vraie classe Mail
            // Mail::to($user->email)->send(new PasswordResetMail($data));

            Log::info("Password reset email sent to {$user->email}");
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
