<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\StockAlert;
use App\Models\StockMovement;
use App\Models\StockExit;
use App\Models\StockExitDetail;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stats principales ──────────────────────────────────
        $totalUsers    = User::count();
        $totalProducts = Product::count();
        $lowStock      = Product::where('stock_actuel', '>', 0)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum')
            ->count();
        $stockValue    = Product::sum(DB::raw('stock_actuel * prix_achat'));

        // ── Derniers utilisateurs ──────────────────────────────
        $recentUsers = User::latest()->take(5)->get();

        // ── Produits en alerte ─────────────────────────────────
        $lowStockProducts = Product::select('id', 'name', 'stock_actuel', 'stock_minimum', 'category_id')
            ->with('category:id,name')
            ->where(function ($q) {
                $q->where('stock_actuel', '<=', 0)
                    ->orWhereColumn('stock_actuel', '<=', 'stock_minimum');
            })
            ->orderBy('stock_actuel')
            ->take(5)
            ->get();

        // ── Activités récentes (mouvements stock) ──────────────
        $recentActivities = StockMovement::select(
            'id',
            'product_id',
            'user_id',
            'type_mouvement',
            'quantite_mouvement',
            'created_at'
        )
            ->with(['product:id,name', 'user:id,name'])
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($mv) {
                return [
                    'icon'        => $mv->type_mouvement === 'entree'
                        ? 'arrow-down'
                        : ($mv->type_mouvement === 'sortie' ? 'arrow-up' : 'exchange-alt'),
                    'title'       => ucfirst($mv->type_mouvement) . ' — ' . ($mv->product->name ?? '—'),
                    'description' => 'Par ' . ($mv->user->name ?? '—') . ' · Qté : ' . $mv->quantite_mouvement,
                    'time'        => $mv->created_at->diffForHumans(),
                ];
            });

        // ── Graphique 1 : Ventes + Mouvements 7 jours ─────────
        $ventesLabels = [];
        $ventesData   = [];
        $entreesData  = [];
        $sortiesData  = [];

        for ($i = 6; $i >= 0; $i--) {
            $date           = now()->subDays($i);
            $dateStr        = $date->toDateString();
            $ventesLabels[] = $date->format('d/m');

            // Ventes depuis la table sales
            $ventesData[] = (float) Sale::whereDate('created_at', $dateStr)
                ->sum('total_amount');

            // Mouvements stock
            $entreesData[] = (int) StockMovement::whereDate('created_at', $dateStr)
                ->where('type_mouvement', 'entree')
                ->sum('quantite_mouvement');

            $sortiesData[] = (int) StockMovement::whereDate('created_at', $dateStr)
                ->where('type_mouvement', 'sortie')
                ->sum('quantite_mouvement');
        }

        $chartVentes     = ['labels' => $ventesLabels, 'data' => $ventesData];
        $chartMouvements = [
            'labels'  => $ventesLabels,
            'entrees' => $entreesData,
            'sorties' => $sortiesData,
        ];

        // ── Graphique 2 : Valeur stock par catégorie (donut) ───
        $catLabels = [];
        $catData   = [];

        $categories = Category::withCount('products')
            ->having('products_count', '>', 0)
            ->orderBy('name')
            ->get();

        foreach ($categories as $cat) {
            $valeur = (int) Product::where('category_id', $cat->id)
                ->sum(DB::raw('stock_actuel * prix_achat'));
            if ($valeur > 0) {
                $catLabels[] = $cat->name;
                $catData[]   = $valeur;
            }
        }

        $chartCategories = ['labels' => $catLabels, 'data' => $catData];

        // ── Graphique 3 : Top 5 produits par stock actuel ─────
        $topProduits = Product::select('name', 'stock_actuel')
            ->where('stock_actuel', '>', 0)
            ->orderByDesc('stock_actuel')
            ->take(5)
            ->get();

        $chartTopProduits = [
            'labels' => $topProduits->pluck('name')->toArray(),
            'data'   => $topProduits->pluck('stock_actuel')->toArray(),
        ];

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'lowStock',
            'stockValue',
            'recentUsers',
            'recentActivities',
            'lowStockProducts',
            'chartVentes',
            'chartMouvements',
            'chartCategories',
            'chartTopProduits'
        ));
    }
}
