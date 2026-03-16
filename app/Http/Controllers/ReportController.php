<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\StockMovement;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,gestionnaire');
    }

    public function index()
    {
        return view('reports.index');
    }

    // Rapport de valeur du stock
    public function stockValue(Request $request)
    {
        $query = Product::with('category');

        // Filtrage par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();

        $totalValue = $products->sum(function ($product) {
            return $product->stock_actuel * $product->prix_achat;
        });

        $totalQuantity = $products->sum('stock_actuel');

        $categories = Category::all();

        return view('reports.stock-value', compact('products', 'totalValue', 'totalQuantity', 'categories'));
    }

    // Rapport des ventes
    public function sales(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->toDateString());

        $query = StockExit::with(['details.product', 'user'])
            ->ventes()
            ->valide()
            ->dateRange($dateDebut, $dateFin);

        $exits = $query->get();

        // Statistiques
        $stats = [
            'total_ventes' => $exits->sum('montant_total'),
            'nombre_ventes' => $exits->count(),
            'vente_moyenne' => $exits->avg('montant_total'),
        ];

        // Calculer le bénéfice total
        $totalBenefice = 0;
        foreach ($exits as $exit) {
            $totalBenefice += $exit->getTotalBenefice();
        }
        $stats['benefice_total'] = $totalBenefice;

        // Ventes par jour
        $ventesParJour = $exits->groupBy(function ($exit) {
            return $exit->date_sortie->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->date_sortie->format('d/m/Y'),
                'montant' => $group->sum('montant_total'),
                'nombre' => $group->count(),
            ];
        });

        // Top 10 produits vendus
        $topProduits = DB::table('stock_exit_details')
            ->join('products', 'stock_exit_details.product_id', '=', 'products.id')
            ->join('stock_exits', 'stock_exit_details.stock_exit_id', '=', 'stock_exits.id')
            ->where('stock_exits.type_sortie', 'vente')
            ->where('stock_exits.statut', 'valide')
            ->whereBetween('stock_exits.date_sortie', [$dateDebut, $dateFin])
            ->select(
                'products.name',
                DB::raw('SUM(stock_exit_details.quantite) as total_quantite'),
                DB::raw('SUM(stock_exit_details.sous_total) as total_ventes')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_ventes')
            ->limit(10)
            ->get();

        return view('reports.sales', compact('exits', 'stats', 'ventesParJour', 'topProduits', 'dateDebut', 'dateFin'));
    }

    // Rapport des achats
    public function purchases(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->toDateString());

        $query = StockEntry::with(['details.product', 'supplier', 'user'])
            ->valide()
            ->dateRange($dateDebut, $dateFin);

        $entries = $query->get();

        // Statistiques
        $stats = [
            'total_achats' => $entries->sum('montant_total'),
            'nombre_achats' => $entries->count(),
            'achat_moyen' => $entries->avg('montant_total'),
        ];

        // Achats par jour
        $achatsParJour = $entries->groupBy(function ($entry) {
            return $entry->date_entree->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->date_entree->format('d/m/Y'),
                'montant' => $group->sum('montant_total'),
                'nombre' => $group->count(),
            ];
        });

        // Achats par fournisseur
        $achatsParFournisseur = $entries->groupBy('supplier_id')
            ->map(function ($group) {
                return [
                    'fournisseur' => $group->first()->supplier->name,
                    'montant' => $group->sum('montant_total'),
                    'nombre' => $group->count(),
                ];
            })
            ->sortByDesc('montant');

        return view('reports.purchases', compact('entries', 'stats', 'achatsParJour', 'achatsParFournisseur', 'dateDebut', 'dateFin'));
    }

    // Rapport des mouvements de stock
    public function movements(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->toDateString());
        $productId = $request->get('product_id');

        $query = StockMovement::with(['product', 'user'])
            ->dateRange($dateDebut . ' 00:00:00', $dateFin . ' 23:59:59');

        if ($productId) {
            $query->where('product_id', $productId);
        }

        $movements = $query->latest()->get();

        $products = Product::orderBy('name')->get();

        // Statistiques
        $stats = [
            'total_entrees' => $movements->where('type_mouvement', 'entree')->sum('quantite_mouvement'),
            'total_sorties' => $movements->where('type_mouvement', 'sortie')->sum('quantite_mouvement'),
            'total_ajustements' => $movements->where('type_mouvement', 'ajustement')->count(),
        ];

        return view('reports.movements', compact('movements', 'stats', 'products', 'dateDebut', 'dateFin', 'productId'));
    }

    // Rapport de rentabilité
    public function profitability(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->toDateString());
        $dateFin = $request->get('date_fin', now()->toDateString());

        // Ventes
        $ventes = StockExit::ventes()->valide()
            ->dateRange($dateDebut, $dateFin)
            ->sum('montant_total');

        // Achats
        $achats = StockEntry::valide()
            ->dateRange($dateDebut, $dateFin)
            ->sum('montant_total');

        // Bénéfice brut
        $exits = StockExit::with('details.product')
            ->ventes()
            ->valide()
            ->dateRange($dateDebut, $dateFin)
            ->get();

        $beneficeBrut = 0;
        foreach ($exits as $exit) {
            $beneficeBrut += $exit->getTotalBenefice();
        }

        $stats = [
            'ventes' => $ventes,
            'achats' => $achats,
            'benefice_brut' => $beneficeBrut,
            'marge' => $ventes > 0 ? ($beneficeBrut / $ventes) * 100 : 0,
        ];

        return view('reports.profitability', compact('stats', 'dateDebut', 'dateFin'));
    }

    // Export PDF/Excel (à implémenter)
    public function export(Request $request)
    {
        // TODO: Implémenter l'export PDF/Excel
    }
}
