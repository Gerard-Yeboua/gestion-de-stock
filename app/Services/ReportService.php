<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Générer le rapport de valeur du stock
     */
    public function generateStockValueReport($categoryId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();

        $data = [];
        $totalValue = 0;
        $totalQuantity = 0;

        foreach ($products as $product) {
            $value = $product->stock_actuel * $product->prix_achat;
            $totalValue += $value;
            $totalQuantity += $product->stock_actuel;

            $data[] = [
                'product' => $product->name,
                'category' => $product->category->name ?? 'N/A',
                'quantite' => $product->stock_actuel,
                'prix_achat' => $product->prix_achat,
                'valeur' => $value,
            ];
        }

        return [
            'data' => $data,
            'total_value' => $totalValue,
            'total_quantity' => $totalQuantity,
            'average_value' => count($data) > 0 ? $totalValue / count($data) : 0,
        ];
    }

    /**
     * Générer le rapport des ventes
     */
    public function generateSalesReport($dateDebut, $dateFin)
    {
        $exits = StockExit::with(['details.product', 'user'])
            ->ventes()
            ->valide()
            ->dateRange($dateDebut, $dateFin)
            ->get();

        $totalVentes = 0;
        $totalBenefice = 0;
        $data = [];

        foreach ($exits as $exit) {
            $benefice = $exit->getTotalBenefice();
            $totalVentes += $exit->montant_total;
            $totalBenefice += $benefice;

            $data[] = [
                'numero_facture' => $exit->numero_facture,
                'date' => $exit->date_sortie->format('d/m/Y'),
                'montant' => $exit->montant_total,
                'benefice' => $benefice,
                'user' => $exit->user->name,
            ];
        }

        return [
            'data' => $data,
            'total_ventes' => $totalVentes,
            'total_benefice' => $totalBenefice,
            'nombre_ventes' => count($data),
            'vente_moyenne' => count($data) > 0 ? $totalVentes / count($data) : 0,
            'marge_moyenne' => $totalVentes > 0 ? ($totalBenefice / $totalVentes) * 100 : 0,
        ];
    }

    /**
     * Générer le rapport des achats
     */
    public function generatePurchasesReport($dateDebut, $dateFin)
    {
        $entries = StockEntry::with(['details.product', 'supplier', 'user'])
            ->valide()
            ->dateRange($dateDebut, $dateFin)
            ->get();

        $totalAchats = 0;
        $data = [];

        foreach ($entries as $entry) {
            $totalAchats += $entry->montant_total;

            $data[] = [
                'numero_bon' => $entry->numero_bon,
                'date' => $entry->date_entree->format('d/m/Y'),
                'fournisseur' => $entry->supplier->name,
                'montant' => $entry->montant_total,
                'user' => $entry->user->name,
            ];
        }

        return [
            'data' => $data,
            'total_achats' => $totalAchats,
            'nombre_achats' => count($data),
            'achat_moyen' => count($data) > 0 ? $totalAchats / count($data) : 0,
        ];
    }

    /**
     * Générer le rapport de rentabilité
     */
    public function generateProfitabilityReport($dateDebut, $dateFin)
    {
        // Ventes
        $salesReport = $this->generateSalesReport($dateDebut, $dateFin);

        // Achats
        $purchasesReport = $this->generatePurchasesReport($dateDebut, $dateFin);

        $beneficeNet = $salesReport['total_benefice'];
        $chiffreAffaires = $salesReport['total_ventes'];
        $coutAchats = $purchasesReport['total_achats'];

        return [
            'chiffre_affaires' => $chiffreAffaires,
            'cout_achats' => $coutAchats,
            'benefice_brut' => $salesReport['total_benefice'],
            'benefice_net' => $beneficeNet,
            'marge_brute' => $chiffreAffaires > 0 ? ($salesReport['total_benefice'] / $chiffreAffaires) * 100 : 0,
            'nombre_ventes' => $salesReport['nombre_ventes'],
            'nombre_achats' => $purchasesReport['nombre_achats'],
        ];
    }

    /**
     * Générer le rapport des produits les plus vendus
     */
    public function generateTopProductsReport($dateDebut, $dateFin, $limit = 10)
    {
        $topProducts = DB::table('stock_exit_details')
            ->join('products', 'stock_exit_details.product_id', '=', 'products.id')
            ->join('stock_exits', 'stock_exit_details.stock_exit_id', '=', 'stock_exits.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('stock_exits.type_sortie', 'vente')
            ->where('stock_exits.statut', 'valide')
            ->whereBetween('stock_exits.date_sortie', [$dateDebut, $dateFin])
            ->select(
                'products.id',
                'products.name',
                'categories.name as category',
                DB::raw('SUM(stock_exit_details.quantite) as total_quantite'),
                DB::raw('SUM(stock_exit_details.sous_total) as total_ventes'),
                DB::raw('COUNT(DISTINCT stock_exits.id) as nombre_ventes')
            )
            ->groupBy('products.id', 'products.name', 'categories.name')
            ->orderByDesc('total_ventes')
            ->limit($limit)
            ->get();

        return $topProducts;
    }

    /**
     * Générer le rapport des mouvements de stock
     */
    public function generateMovementsReport($dateDebut, $dateFin, $productId = null)
    {
        $query = StockMovement::with(['product', 'user'])
            ->dateRange($dateDebut . ' 00:00:00', $dateFin . ' 23:59:59');

        if ($productId) {
            $query->where('product_id', $productId);
        }

        $movements = $query->latest()->get();

        $totalEntrees = $movements->where('type_mouvement', 'entree')->sum('quantite_mouvement');
        $totalSorties = $movements->where('type_mouvement', 'sortie')->sum('quantite_mouvement');
        $totalAjustements = $movements->where('type_mouvement', 'ajustement')->count();

        return [
            'movements' => $movements,
            'total_entrees' => $totalEntrees,
            'total_sorties' => $totalSorties,
            'total_ajustements' => $totalAjustements,
            'nombre_mouvements' => $movements->count(),
        ];
    }

    /**
     * Générer les statistiques du tableau de bord
     */
    public function generateDashboardStats()
    {
        $today = now()->toDateString();
        $thisMonth = [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()];

        return [
            // Produits
            'total_products' => Product::count(),
            'low_stock_count' => Product::lowStock()->count(),
            'out_of_stock_count' => Product::outOfStock()->count(),
            'total_stock_value' => Product::sum(DB::raw('stock_actuel * prix_achat')),

            // Ventes aujourd'hui
            'today_sales' => StockExit::today()->ventes()->valide()->sum('montant_total'),
            'today_sales_count' => StockExit::today()->ventes()->valide()->count(),

            // Ventes ce mois
            'month_sales' => StockExit::thisMonth()->ventes()->valide()->sum('montant_total'),
            'month_sales_count' => StockExit::thisMonth()->ventes()->valide()->count(),

            // Achats ce mois
            'month_purchases' => StockEntry::thisMonth()->valide()->sum('montant_total'),
            'month_purchases_count' => StockEntry::thisMonth()->valide()->count(),
        ];
    }
}
