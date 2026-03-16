<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockAlert;
use App\Models\StockEntry;
use App\Models\StockExit;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Ajuster le stock d'un produit
     */
    public function adjustStock(Product $product, int $quantite, string $motif = null)
    {
        $ancienStock = $product->stock_actuel;
        $product->stock_actuel = $quantite;
        $product->save();

        // Enregistrer le mouvement
        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type_mouvement' => 'ajustement',
            'quantite_avant' => $ancienStock,
            'quantite_apres' => $quantite,
            'quantite_mouvement' => abs($quantite - $ancienStock),
            'motif' => $motif,
        ]);

        // Vérifier et créer une alerte si nécessaire
        $product->checkAndCreateAlert();

        return $product;
    }

    /**
     * Obtenir la valeur totale du stock
     */
    public function getStockValue($categoryId = null)
    {
        $query = Product::query();

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->sum(DB::raw('stock_actuel * prix_achat'));
    }

    /**
     * Obtenir les produits en stock bas
     */
    public function getLowStockProducts()
    {
        return Product::with('category')
            ->lowStock()
            ->orderBy('stock_actuel', 'asc')
            ->get();
    }

    /**
     * Obtenir les produits en rupture de stock
     */
    public function getOutOfStockProducts()
    {
        return Product::with('category')
            ->outOfStock()
            ->get();
    }

    /**
     * Obtenir les mouvements de stock
     */
    public function getStockMovements($productId = null, $dateDebut = null, $dateFin = null, $type = null)
    {
        $query = StockMovement::with(['product', 'user']);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($type) {
            $query->where('type_mouvement', $type);
        }

        if ($dateDebut) {
            $query->whereDate('created_at', '>=', $dateDebut);
        }

        if ($dateFin) {
            $query->whereDate('created_at', '<=', $dateFin);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Calculer les statistiques du stock
     */
    public function getStockStatistics()
    {
        return [
            'total_products' => Product::count(),
            'total_stock_value' => $this->getStockValue(),
            'low_stock_count' => Product::lowStock()->count(),
            'out_of_stock_count' => Product::outOfStock()->count(),
            'total_items' => Product::sum('stock_actuel'),
        ];
    }

    /**
     * Obtenir les statistiques des entrées
     */
    public function getEntryStatistics($dateDebut = null, $dateFin = null)
    {
        $query = StockEntry::valide();

        if ($dateDebut && $dateFin) {
            $query->dateRange($dateDebut, $dateFin);
        }

        return [
            'total_entries' => $query->count(),
            'total_amount' => $query->sum('montant_total'),
            'average_amount' => $query->avg('montant_total'),
        ];
    }

    /**
     * Obtenir les statistiques des sorties
     */
    public function getExitStatistics($dateDebut = null, $dateFin = null)
    {
        $query = StockExit::ventes()->valide();

        if ($dateDebut && $dateFin) {
            $query->dateRange($dateDebut, $dateFin);
        }

        $exits = $query->get();

        $totalBenefice = 0;
        foreach ($exits as $exit) {
            $totalBenefice += $exit->getTotalBenefice();
        }

        return [
            'total_exits' => $exits->count(),
            'total_amount' => $exits->sum('montant_total'),
            'average_amount' => $exits->avg('montant_total'),
            'total_benefice' => $totalBenefice,
        ];
    }

    /**
     * Vérifier la disponibilité d'un produit
     */
    public function checkAvailability(Product $product, int $quantite)
    {
        return [
            'available' => $product->stock_actuel >= $quantite,
            'stock_actuel' => $product->stock_actuel,
            'quantite_demandee' => $quantite,
            'difference' => $product->stock_actuel - $quantite,
        ];
    }

    /**
     * Transférer du stock entre produits (si applicable)
     */
    public function transferStock(Product $source, Product $destination, int $quantite, string $motif)
    {
        if (!$source->hasStock($quantite)) {
            throw new \Exception("Stock insuffisant dans le produit source");
        }

        DB::beginTransaction();
        try {
            // Diminuer le stock source
            $source->updateStock($quantite, 'sortie', "Transfert vers {$destination->name}");

            // Augmenter le stock destination
            $destination->updateStock($quantite, 'entree', "Transfert depuis {$source->name}");

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
