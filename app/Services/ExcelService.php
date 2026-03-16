<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\StockMovement;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

class ExcelService
{
    /**
     * Exporter la liste des produits
     */
    public function exportProducts($categoryId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();

        $data = [];
        $data[] = ['ID', 'Nom', 'Catégorie', 'Code-barres', 'Prix Achat', 'Prix Vente', 'Stock Actuel', 'Stock Minimum', 'Unité', 'Valeur Stock', 'Marge %'];

        foreach ($products as $product) {
            $data[] = [
                $product->id,
                $product->name,
                $product->category->name ?? 'N/A',
                $product->code_barre ?? '',
                $product->prix_achat,
                $product->prix_vente,
                $product->stock_actuel,
                $product->stock_minimum,
                $product->unite,
                $product->valeur_stock,
                number_format($product->marge_beneficiaire, 2),
            ];
        }

        return $this->createExcelFromArray($data, 'produits_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter les entrées de stock
     */
    public function exportStockEntries($dateDebut = null, $dateFin = null)
    {
        $query = StockEntry::with(['supplier', 'user', 'details.product']);

        if ($dateDebut && $dateFin) {
            $query->dateRange($dateDebut, $dateFin);
        }

        $entries = $query->valide()->get();

        $data = [];
        $data[] = ['Numéro Bon', 'Date', 'Fournisseur', 'Montant Total', 'Utilisateur', 'Statut', 'Notes'];

        foreach ($entries as $entry) {
            $data[] = [
                $entry->numero_bon,
                $entry->date_entree->format('d/m/Y'),
                $entry->supplier->name,
                $entry->montant_total,
                $entry->user->name,
                $entry->statut,
                $entry->notes ?? '',
            ];
        }

        return $this->createExcelFromArray($data, 'entrees_stock_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter les sorties de stock
     */
    public function exportStockExits($dateDebut = null, $dateFin = null, $typeSortie = null)
    {
        $query = StockExit::with(['user', 'details.product']);

        if ($dateDebut && $dateFin) {
            $query->dateRange($dateDebut, $dateFin);
        }

        if ($typeSortie) {
            $query->where('type_sortie', $typeSortie);
        }

        $exits = $query->valide()->get();

        $data = [];
        $data[] = ['Numéro Facture', 'Date', 'Type', 'Montant Total', 'Bénéfice', 'Utilisateur', 'Statut', 'Notes'];

        foreach ($exits as $exit) {
            $data[] = [
                $exit->numero_facture,
                $exit->date_sortie->format('d/m/Y'),
                $exit->type_sortie,
                $exit->montant_total,
                $exit->getTotalBenefice(),
                $exit->user->name,
                $exit->statut,
                $exit->notes ?? '',
            ];
        }

        return $this->createExcelFromArray($data, 'sorties_stock_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter les mouvements de stock
     */
    public function exportStockMovements($productId = null, $dateDebut = null, $dateFin = null)
    {
        $query = StockMovement::with(['product', 'user']);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($dateDebut && $dateFin) {
            $query->dateRange($dateDebut . ' 00:00:00', $dateFin . ' 23:59:59');
        }

        $movements = $query->latest()->get();

        $data = [];
        $data[] = ['Date', 'Produit', 'Type', 'Qté Avant', 'Qté Mouvement', 'Qté Après', 'Référence', 'Utilisateur', 'Motif'];

        foreach ($movements as $movement) {
            $data[] = [
                $movement->created_at->format('d/m/Y H:i'),
                $movement->product->name,
                $movement->type_mouvement_label,
                $movement->quantite_avant,
                $movement->quantite_mouvement,
                $movement->quantite_apres,
                $movement->reference ?? '',
                $movement->user->name,
                $movement->motif ?? '',
            ];
        }

        return $this->createExcelFromArray($data, 'mouvements_stock_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter le rapport de valeur du stock
     */
    public function exportStockValueReport($categoryId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();

        $data = [];
        $data[] = ['Produit', 'Catégorie', 'Stock Actuel', 'Prix Achat', 'Valeur Totale'];

        $totalValue = 0;
        foreach ($products as $product) {
            $value = $product->stock_actuel * $product->prix_achat;
            $totalValue += $value;

            $data[] = [
                $product->name,
                $product->category->name ?? 'N/A',
                $product->stock_actuel,
                $product->prix_achat,
                $value,
            ];
        }

        $data[] = []; // Ligne vide
        $data[] = ['TOTAL', '', '', '', $totalValue];

        return $this->createExcelFromArray($data, 'valeur_stock_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter les produits en alerte
     */
    public function exportLowStockProducts()
    {
        $products = Product::with('category')
            ->lowStock()
            ->orderBy('stock_actuel', 'asc')
            ->get();

        $data = [];
        $data[] = ['Produit', 'Catégorie', 'Stock Actuel', 'Stock Minimum', 'Différence', 'Statut'];

        foreach ($products as $product) {
            $statut = $product->stock_actuel <= 0 ? 'RUPTURE' : 'ALERTE';

            $data[] = [
                $product->name,
                $product->category->name ?? 'N/A',
                $product->stock_actuel,
                $product->stock_minimum,
                $product->stock_actuel - $product->stock_minimum,
                $statut,
            ];
        }

        return $this->createExcelFromArray($data, 'produits_alerte_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter un rapport de ventes détaillé
     */
    public function exportDetailedSalesReport($dateDebut, $dateFin)
    {
        $exits = StockExit::with(['details.product', 'user'])
            ->ventes()
            ->valide()
            ->dateRange($dateDebut, $dateFin)
            ->get();

        $data = [];
        $data[] = ['Date', 'N° Facture', 'Produit', 'Quantité', 'Prix Unitaire', 'Sous-total', 'Prix Achat', 'Bénéfice', 'Utilisateur'];

        foreach ($exits as $exit) {
            foreach ($exit->details as $detail) {
                $benefice = $detail->getBenefice();

                $data[] = [
                    $exit->date_sortie->format('d/m/Y'),
                    $exit->numero_facture,
                    $detail->product->name,
                    $detail->quantite,
                    $detail->prix_unitaire,
                    $detail->sous_total,
                    $detail->product->prix_achat,
                    $benefice,
                    $exit->user->name,
                ];
            }
        }

        return $this->createExcelFromArray($data, 'ventes_detaillees_' . now()->format('Y-m-d'));
    }

    /**
     * Exporter un template d'import de produits
     */
    public function exportProductsTemplate()
    {
        $data = [];
        $data[] = ['Nom*', 'Code-barres', 'Catégorie ID*', 'Description', 'Prix Achat*', 'Prix Vente*', 'Stock Actuel*', 'Stock Minimum*', 'Unité*'];
        $data[] = ['Exemple Produit', '1234567890', '1', 'Description du produit', '1000', '1500', '50', '10', 'pièce'];

        return $this->createExcelFromArray($data, 'template_import_produits');
    }

    /**
     * Créer un fichier Excel à partir d'un tableau
     */
    protected function createExcelFromArray(array $data, string $filename)
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Remplir les données
        foreach ($data as $rowIndex => $row) {
            foreach ($row as $colIndex => $value) {
                $sheet->setCellValueByColumnAndRow($colIndex + 1, $rowIndex + 1, $value);
            }
        }

        // Styliser la première ligne (header)
        if (count($data) > 0) {
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
            ];
            $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray($headerStyle);
        }

        // Auto-size colonnes
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Créer le writer et retourner le download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $tempFile = tempnam(sys_get_temp_dir(), 'excel_');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename . '.xlsx')->deleteFileAfterSend(true);
    }

    /**
     * Importer des produits depuis un fichier Excel
     */
    public function importProducts($file)
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $imported = 0;
        $errors = [];

        // Sauter la première ligne (header)
        array_shift($rows);

        foreach ($rows as $index => $row) {
            try {
                // Vérifier que la ligne n'est pas vide
                if (empty($row[0])) continue;

                Product::create([
                    'name' => $row[0],
                    'code_barre' => $row[1] ?? null,
                    'category_id' => $row[2],
                    'description' => $row[3] ?? null,
                    'prix_achat' => $row[4],
                    'prix_vente' => $row[5],
                    'stock_actuel' => $row[6],
                    'stock_minimum' => $row[7],
                    'unite' => $row[8],
                ]);

                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'errors' => $errors,
        ];
    }
}
