<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\StockAlert;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Obtenir les statistiques pour le dashboard selon le rôle
     */
    public function getDashboardStats(User $user)
    {
        // Utiliser le cache pour améliorer les performances (5 minutes)
        $cacheKey = "dashboard_stats_{$user->id}_" . now()->format('Y-m-d-H');

        return Cache::remember($cacheKey, 300, function () use ($user) {
            $stats = [
                'common' => $this->getCommonStats(),
            ];

            if ($user->isAdmin() || $user->isGestionnaire()) {
                $stats['admin'] = $this->getAdminStats();
                $stats['inventory'] = $this->getInventoryStats();
            }

            if ($user->isCaissier()) {
                $stats['caissier'] = $this->getCaissierStats($user);
            }

            return $stats;
        });
    }

    /**
     * Statistiques communes à tous les utilisateurs
     */
    protected function getCommonStats()
    {
        return [
            'total_products' => Product::count(),
            'low_stock_count' => Product::lowStock()->count(),
            'out_of_stock_count' => Product::outOfStock()->count(),
            'total_categories' => Category::count(),

            // Ventes du jour
            'today_sales' => StockExit::today()->ventes()->valide()->sum('montant_total'),
            'today_sales_count' => StockExit::today()->ventes()->valide()->count(),

            // Ventes du mois
            'month_sales' => StockExit::thisMonth()->ventes()->valide()->sum('montant_total'),
            'month_sales_count' => StockExit::thisMonth()->ventes()->valide()->count(),
        ];
    }

    /**
     * Statistiques pour admin et gestionnaire
     */
    protected function getAdminStats()
    {
        return [
            'total_suppliers' => Supplier::count(),
            'total_users' => User::count(),
            'unresolved_alerts' => StockAlert::unresolved()->count(),

            // Entrées du mois
            'month_entries' => StockEntry::thisMonth()->valide()->sum('montant_total'),
            'month_entries_count' => StockEntry::thisMonth()->valide()->count(),

            // Valeur du stock
            'total_stock_value' => $this->getTotalStockValue(),
        ];
    }

    /**
     * Statistiques d'inventaire
     */
    protected function getInventoryStats()
    {
        return [
            'total_items' => Product::sum('stock_actuel'),
            'products_in_stock' => Product::inStock()->count(),
            'categories_count' => Category::withCount('products')->get()->count(),
        ];
    }

    /**
     * Statistiques pour caissier
     */
    protected function getCaissierStats(User $user)
    {
        return [
            'my_today_sales' => StockExit::today()
                ->ventes()
                ->valide()
                ->where('user_id', $user->id)
                ->sum('montant_total'),
            'my_today_sales_count' => StockExit::today()
                ->ventes()
                ->valide()
                ->where('user_id', $user->id)
                ->count(),
            'my_month_sales' => StockExit::thisMonth()
                ->ventes()
                ->valide()
                ->where('user_id', $user->id)
                ->sum('montant_total'),
            'my_month_sales_count' => StockExit::thisMonth()
                ->ventes()
                ->valide()
                ->where('user_id', $user->id)
                ->count(),
        ];
    }

    /**
     * Obtenir les données pour le graphique des ventes (7 derniers jours)
     */
    public function getSalesChartData($days = 7)
    {
        $cacheKey = "sales_chart_{$days}_" . now()->format('Y-m-d');

        return Cache::remember($cacheKey, 3600, function () use ($days) {
            $data = [];
            $labels = [];

            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $labels[] = $date->format('d/m');

                $total = StockExit::whereDate('date_sortie', $date->toDateString())
                    ->ventes()
                    ->valide()
                    ->sum('montant_total');

                $data[] = (float) $total;
            }

            return [
                'labels' => $labels,
                'data' => $data,
            ];
        });
    }

    /**
     * Obtenir les top produits vendus
     */
    public function getTopProducts($limit = 5, $period = 'month')
    {
        $cacheKey = "top_products_{$period}_{$limit}_" . now()->format('Y-m-d');

        return Cache::remember($cacheKey, 3600, function () use ($limit, $period) {
            $query = DB::table('stock_exit_details')
                ->join('products', 'stock_exit_details.product_id', '=', 'products.id')
                ->join('stock_exits', 'stock_exit_details.stock_exit_id', '=', 'stock_exits.id')
                ->where('stock_exits.type_sortie', 'vente')
                ->where('stock_exits.statut', 'valide');

            // Filtrer par période
            if ($period === 'month') {
                $query->whereMonth('stock_exits.date_sortie', now()->month)
                    ->whereYear('stock_exits.date_sortie', now()->year);
            } elseif ($period === 'week') {
                $query->whereBetween('stock_exits.date_sortie', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);
            } elseif ($period === 'today') {
                $query->whereDate('stock_exits.date_sortie', now()->toDateString());
            }

            return $query->select(
                'products.id',
                'products.name',
                DB::raw('SUM(stock_exit_details.quantite) as total_quantite'),
                DB::raw('SUM(stock_exit_details.sous_total) as total_ventes')
            )
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('total_quantite')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Obtenir les produits en alerte
     */
    public function getLowStockProducts($limit = 5)
    {
        return Product::with('category')
            ->lowStock()
            ->orderBy('stock_actuel', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtenir les dernières entrées
     */
    public function getRecentEntries($limit = 5)
    {
        return StockEntry::with(['supplier', 'user'])
            ->latest('date_entree')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtenir les dernières sorties
     */
    public function getRecentExits($userId = null, $limit = 5)
    {
        $query = StockExit::with('user')->latest('date_sortie');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Obtenir les alertes récentes non résolues
     */
    public function getRecentAlerts($limit = 5)
    {
        return StockAlert::with('product')
            ->unresolved()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Obtenir la valeur totale du stock
     */
    protected function getTotalStockValue()
    {
        return Product::sum(DB::raw('stock_actuel * prix_achat'));
    }

    /**
     * Obtenir les statistiques par catégorie
     */
    public function getCategoryStats()
    {
        return Category::withCount('products')
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'products_count' => $category->products_count,
                    'total_stock' => $category->products()->sum('stock_actuel'),
                    'stock_value' => $category->getTotalStockValue(),
                ];
            });
    }

    /**
     * Obtenir les statistiques de performance des utilisateurs
     */
    public function getUserPerformanceStats($period = 'month')
    {
        $query = StockExit::with('user')
            ->ventes()
            ->valide();

        if ($period === 'month') {
            $query->thisMonth();
        } elseif ($period === 'week') {
            $query->whereBetween('date_sortie', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        } elseif ($period === 'today') {
            $query->today();
        }

        return $query->get()
            ->groupBy('user_id')
            ->map(function ($exits, $userId) {
                $user = $exits->first()->user;
                return [
                    'user_name' => $user->name,
                    'sales_count' => $exits->count(),
                    'total_sales' => $exits->sum('montant_total'),
                    'average_sale' => $exits->avg('montant_total'),
                ];
            })
            ->sortByDesc('total_sales')
            ->values();
    }

    /**
     * Obtenir les tendances de ventes (comparaison mois actuel vs mois précédent)
     */
    public function getSalesTrends()
    {
        $currentMonth = StockExit::thisMonth()
            ->ventes()
            ->valide()
            ->sum('montant_total');

        $lastMonth = StockExit::whereMonth('date_sortie', now()->subMonth()->month)
            ->whereYear('date_sortie', now()->subMonth()->year)
            ->ventes()
            ->valide()
            ->sum('montant_total');

        $difference = $currentMonth - $lastMonth;
        $percentage = $lastMonth > 0 ? ($difference / $lastMonth) * 100 : 0;

        return [
            'current_month' => $currentMonth,
            'last_month' => $lastMonth,
            'difference' => $difference,
            'percentage' => round($percentage, 2),
            'trend' => $difference >= 0 ? 'up' : 'down',
        ];
    }

    /**
     * Obtenir les statistiques d'alertes
     */
    public function getAlertStats()
    {
        return [
            'total_unresolved' => StockAlert::unresolved()->count(),
            'rupture' => StockAlert::unresolved()->rupture()->count(),
            'stock_minimum' => StockAlert::unresolved()->stockMinimum()->count(),
            'expiration' => StockAlert::unresolved()->expiration()->count(),
            'today' => StockAlert::whereDate('created_at', now()->toDateString())->count(),
            'week' => StockAlert::recent()->count(),
        ];
    }

    /**
     * Vider le cache du dashboard
     */
    public function clearDashboardCache()
    {
        Cache::flush();

        Log::info('Dashboard cache cleared');
    }

    /**
     * Obtenir un résumé complet pour le rapport
     */
    public function getCompleteSummary()
    {
        return [
            'products' => [
                'total' => Product::count(),
                'in_stock' => Product::inStock()->count(),
                'low_stock' => Product::lowStock()->count(),
                'out_of_stock' => Product::outOfStock()->count(),
            ],
            'sales' => [
                'today' => $this->getSalesStats('today'),
                'month' => $this->getSalesStats('month'),
                'year' => $this->getSalesStats('year'),
            ],
            'purchases' => [
                'month' => $this->getPurchasesStats('month'),
                'year' => $this->getPurchasesStats('year'),
            ],
            'stock_value' => $this->getTotalStockValue(),
            'alerts' => $this->getAlertStats(),
        ];
    }

    /**
     * Obtenir les statistiques de ventes pour une période
     */
    protected function getSalesStats($period)
    {
        $query = StockExit::ventes()->valide();

        if ($period === 'today') {
            $query->today();
        } elseif ($period === 'month') {
            $query->thisMonth();
        } elseif ($period === 'year') {
            $query->thisYear();
        }

        $exits = $query->get();

        return [
            'count' => $exits->count(),
            'total' => $exits->sum('montant_total'),
            'average' => $exits->avg('montant_total'),
        ];
    }

    /**
     * Obtenir les statistiques d'achats pour une période
     */
    protected function getPurchasesStats($period)
    {
        $query = StockEntry::valide();

        if ($period === 'month') {
            $query->thisMonth();
        } elseif ($period === 'year') {
            $query->thisYear();
        }

        $entries = $query->get();

        return [
            'count' => $entries->count(),
            'total' => $entries->sum('montant_total'),
            'average' => $entries->avg('montant_total'),
        ];
    }
}
