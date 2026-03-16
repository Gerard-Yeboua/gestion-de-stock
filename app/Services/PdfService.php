<?php

namespace App\Services;

use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    /**
     * Générer le PDF d'une facture de sortie
     */
    public function generateExitInvoice(StockExit $exit)
    {
        $data = [
            'exit' => $exit->load(['details.product', 'user']),
            'title' => 'Facture de Sortie',
            'numero' => $exit->numero_facture,
            'date' => $exit->date_sortie->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.exit-invoice', $data);

        return $pdf->stream("facture_{$exit->numero_facture}.pdf");
    }

    /**
     * Générer le PDF d'un bon d'entrée
     */
    public function generateEntryReceipt(StockEntry $entry)
    {
        $data = [
            'entry' => $entry->load(['details.product', 'supplier', 'user']),
            'title' => 'Bon d\'Entrée',
            'numero' => $entry->numero_bon,
            'date' => $entry->date_entree->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.entry-receipt', $data);

        return $pdf->stream("bon_entree_{$entry->numero_bon}.pdf");
    }

    /**
     * Générer un rapport de stock en PDF
     */
    public function generateStockReport($products, $title = 'Rapport de Stock')
    {
        $totalValue = $products->sum(function ($product) {
            return $product->stock_actuel * $product->prix_achat;
        });

        $totalQuantity = $products->sum('stock_actuel');

        $data = [
            'products' => $products,
            'title' => $title,
            'total_value' => $totalValue,
            'total_quantity' => $totalQuantity,
            'date' => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('pdf.stock-report', $data);

        return $pdf->stream("rapport_stock_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Générer un rapport de ventes en PDF
     */
    public function generateSalesReport($exits, $dateDebut, $dateFin)
    {
        $totalVentes = $exits->sum('montant_total');
        $totalBenefice = 0;

        foreach ($exits as $exit) {
            $totalBenefice += $exit->getTotalBenefice();
        }

        $data = [
            'exits' => $exits,
            'title' => 'Rapport des Ventes',
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'total_ventes' => $totalVentes,
            'total_benefice' => $totalBenefice,
            'nombre_ventes' => $exits->count(),
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('pdf.sales-report', $data);

        return $pdf->stream("rapport_ventes_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Générer un rapport d'inventaire en PDF
     */
    public function generateInventoryReport($categoryId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();

        $data = [
            'products' => $products,
            'title' => 'Rapport d\'Inventaire',
            'date' => now()->format('d/m/Y H:i'),
            'total_items' => $products->sum('stock_actuel'),
            'total_value' => $products->sum(function ($p) {
                return $p->stock_actuel * $p->prix_achat;
            }),
        ];

        $pdf = Pdf::loadView('pdf.inventory-report', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->stream("inventaire_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Générer un code-barres pour un produit
     */
    public function generateBarcode(Product $product)
    {
        // Utiliser une librairie comme milon/barcode ou picqer/php-barcode-generator
        // Exemple simplifié
        $data = [
            'product' => $product,
            'barcode' => $product->code_barre,
        ];

        $pdf = Pdf::loadView('pdf.barcode', $data)
            ->setPaper([0, 0, 200, 100]); // Petite taille pour étiquette

        return $pdf->stream("barcode_{$product->code_barre}.pdf");
    }

    /**
     * Générer des étiquettes de prix pour plusieurs produits
     */
    public function generatePriceLabels($productIds)
    {
        $products = Product::with('category')->whereIn('id', $productIds)->get();

        $data = [
            'products' => $products,
        ];

        $pdf = Pdf::loadView('pdf.price-labels', $data)
            ->setPaper('a4');

        return $pdf->stream("etiquettes_prix_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Générer un rapport journalier
     */
    public function generateDailyReport($date = null)
    {
        $date = $date ?? now();

        $exits = StockExit::with(['details.product', 'user'])
            ->whereDate('date_sortie', $date)
            ->ventes()
            ->valide()
            ->get();

        $entries = StockEntry::with(['details.product', 'supplier', 'user'])
            ->whereDate('date_entree', $date)
            ->valide()
            ->get();

        $data = [
            'date' => $date->format('d/m/Y'),
            'exits' => $exits,
            'entries' => $entries,
            'total_ventes' => $exits->sum('montant_total'),
            'total_achats' => $entries->sum('montant_total'),
            'nombre_ventes' => $exits->count(),
            'nombre_achats' => $entries->count(),
        ];

        $pdf = Pdf::loadView('pdf.daily-report', $data);

        return $pdf->stream("rapport_journalier_" . $date->format('Y-m-d') . ".pdf");
    }

    /**
     * Configuration par défaut du PDF
     */
    protected function configurePdf($pdf)
    {
        return $pdf->setOption('enable-local-file-access', true)
            ->setOption('footer-center', 'Page [page] sur [toPages]')
            ->setOption('footer-font-size', 8);
    }
}
