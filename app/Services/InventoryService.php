<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    /**
     * Créer une session d'inventaire
     */
    public function startInventory($categoryId = null, $userId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();

        $inventoryData = [
            'id' => uniqid('INV_'),
            'started_at' => now(),
            'started_by' => $userId ?? auth()->id(),
            'category_id' => $categoryId,
            'total_products' => $products->count(),
            'products' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code_barre' => $product->code_barre,
                    'stock_system' => $product->stock_actuel,
                    'stock_physique' => null,
                    'ecart' => null,
                    'status' => 'pending',
                ];
            }),
            'status' => 'in_progress',
        ];

        // Sauvegarder dans la session ou base de données temporaire
        session(['current_inventory' => $inventoryData]);

        Log::info('Inventory started', [
            'inventory_id' => $inventoryData['id'],
            'products_count' => $products->count(),
        ]);

        return $inventoryData;
    }

    /**
     * Mettre à jour le comptage d'un produit
     */
    public function updateProductCount($productId, $stockPhysique)
    {
        $inventory = session('current_inventory');

        if (!$inventory) {
            throw new \Exception('Aucun inventaire en cours');
        }

        // Trouver le produit dans l'inventaire
        $productIndex = collect($inventory['products'])->search(function ($item) use ($productId) {
            return $item['id'] == $productId;
        });

        if ($productIndex === false) {
            throw new \Exception('Produit non trouvé dans l\'inventaire');
        }

        // Mettre à jour le stock physique
        $inventory['products'][$productIndex]['stock_physique'] = $stockPhysique;
        $inventory['products'][$productIndex]['ecart'] =
            $stockPhysique - $inventory['products'][$productIndex]['stock_system'];
        $inventory['products'][$productIndex]['status'] = 'counted';
        $inventory['products'][$productIndex]['counted_at'] = now();

        // Sauvegarder
        session(['current_inventory' => $inventory]);

        return $inventory['products'][$productIndex];
    }

    /**
     * Obtenir la progression de l'inventaire
     */
    public function getInventoryProgress()
    {
        $inventory = session('current_inventory');

        if (!$inventory) {
            return null;
        }

        $total = count($inventory['products']);
        $counted = collect($inventory['products'])->where('status', 'counted')->count();
        $pending = $total - $counted;

        return [
            'total' => $total,
            'counted' => $counted,
            'pending' => $pending,
            'progress_percentage' => $total > 0 ? round(($counted / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Obtenir les écarts de l'inventaire
     */
    public function getInventoryDiscrepancies()
    {
        $inventory = session('current_inventory');

        if (!$inventory) {
            return [];
        }

        return collect($inventory['products'])
            ->where('status', 'counted')
            ->where('ecart', '!=', 0)
            ->sortByDesc(function ($item) {
                return abs($item['ecart']);
            })
            ->values()
            ->all();
    }

    /**
     * Valider et appliquer l'inventaire
     */
    public function validateInventory($applyAdjustments = true)
    {
        $inventory = session('current_inventory');

        if (!$inventory) {
            throw new \Exception('Aucun inventaire en cours');
        }

        // Vérifier que tous les produits ont été comptés
        $uncounted = collect($inventory['products'])->where('status', 'pending')->count();

        if ($uncounted > 0) {
            throw new \Exception("Il reste {$uncounted} produit(s) non compté(s)");
        }

        DB::beginTransaction();
        try {
            $adjustments = [];

            foreach ($inventory['products'] as $productData) {
                if ($productData['ecart'] != 0) {
                    $product = Product::find($productData['id']);

                    if ($applyAdjustments) {
                        // Appliquer l'ajustement
                        $product->stock_actuel = $productData['stock_physique'];
                        $product->save();

                        // Enregistrer le mouvement
                        \App\Models\StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => $inventory['started_by'],
                            'type_mouvement' => 'ajustement',
                            'quantite_avant' => $productData['stock_system'],
                            'quantite_apres' => $productData['stock_physique'],
                            'quantite_mouvement' => abs($productData['ecart']),
                            'reference' => $inventory['id'],
                            'motif' => 'Ajustement inventaire physique',
                        ]);
                    }

                    $adjustments[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'stock_system' => $productData['stock_system'],
                        'stock_physique' => $productData['stock_physique'],
                        'ecart' => $productData['ecart'],
                    ];
                }
            }

            // Finaliser l'inventaire
            $inventory['status'] = 'completed';
            $inventory['completed_at'] = now();
            $inventory['adjustments'] = $adjustments;
            $inventory['total_adjustments'] = count($adjustments);

            // Sauvegarder l'historique
            $this->saveInventoryHistory($inventory);

            DB::commit();

            // Nettoyer la session
            session()->forget('current_inventory');

            Log::info('Inventory validated', [
                'inventory_id' => $inventory['id'],
                'adjustments_count' => count($adjustments),
            ]);

            return $inventory;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Annuler l'inventaire en cours
     */
    public function cancelInventory()
    {
        $inventory = session('current_inventory');

        if (!$inventory) {
            throw new \Exception('Aucun inventaire en cours');
        }

        $inventory['status'] = 'cancelled';
        $inventory['cancelled_at'] = now();

        // Sauvegarder l'historique
        $this->saveInventoryHistory($inventory);

        session()->forget('current_inventory');

        Log::info('Inventory cancelled', [
            'inventory_id' => $inventory['id'],
        ]);

        return true;
    }

    /**
     * Sauvegarder l'historique de l'inventaire
     */
    protected function saveInventoryHistory($inventory)
    {
        // TODO: Sauvegarder dans une table inventories
        // Pour l'instant, sauvegarder dans un fichier JSON
        $filename = storage_path("app/inventories/{$inventory['id']}.json");

        if (!file_exists(dirname($filename))) {
            mkdir(dirname($filename), 0755, true);
        }

        file_put_contents($filename, json_encode($inventory, JSON_PRETTY_PRINT));
    }

    /**
     * Obtenir l'historique des inventaires
     */
    public function getInventoryHistory($limit = 10)
    {
        $inventoriesPath = storage_path('app/inventories');

        if (!file_exists($inventoriesPath)) {
            return [];
        }

        $files = glob($inventoriesPath . '/*.json');

        // Trier par date de modification (plus récent en premier)
        usort($files, function ($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $inventories = [];
        foreach (array_slice($files, 0, $limit) as $file) {
            $data = json_decode(file_get_contents($file), true);
            $inventories[] = $data;
        }

        return $inventories;
    }

    /**
     * Obtenir un inventaire spécifique
     */
    public function getInventory($inventoryId)
    {
        $filename = storage_path("app/inventories/{$inventoryId}.json");

        if (!file_exists($filename)) {
            return null;
        }

        return json_decode(file_get_contents($filename), true);
    }

    /**
     * Exporter l'inventaire en CSV
     */
    public function exportInventory($inventoryId)
    {
        $inventory = $this->getInventory($inventoryId);

        if (!$inventory) {
            throw new \Exception('Inventaire non trouvé');
        }

        $data = [];
        $data[] = ['Produit', 'Code-barres', 'Stock Système', 'Stock Physique', 'Écart', 'Statut'];

        foreach ($inventory['products'] as $product) {
            $data[] = [
                $product['name'],
                $product['code_barre'] ?? '',
                $product['stock_system'],
                $product['stock_physique'] ?? '',
                $product['ecart'] ?? '',
                $product['status'],
            ];
        }

        // Créer le CSV
        $filename = storage_path("app/exports/inventory_{$inventoryId}.csv");

        if (!file_exists(dirname($filename))) {
            mkdir(dirname($filename), 0755, true);
        }

        $fp = fopen($filename, 'w');
        foreach ($data as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        return $filename;
    }

    /**
     * Obtenir les statistiques d'inventaire
     */
    public function getInventoryStats()
    {
        $products = Product::all();

        return [
            'total_products' => $products->count(),
            'total_items' => $products->sum('stock_actuel'),
            'total_value' => $products->sum(function ($product) {
                return $product->stock_actuel * $product->prix_achat;
            }),
            'low_stock_count' => $products->filter(function ($product) {
                return $product->isInAlert();
            })->count(),
            'out_of_stock_count' => $products->filter(function ($product) {
                return $product->isOutOfStock();
            })->count(),
            'categories_count' => Category::count(),
        ];
    }

    /**
     * Générer une liste de comptage pour impression
     */
    public function generateCountingSheet($categoryId = null)
    {
        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('category_id')->orderBy('name')->get();

        return $products->map(function ($product) {
            return [
                'name' => $product->name,
                'code_barre' => $product->code_barre,
                'category' => $product->category->name ?? 'N/A',
                'unite' => $product->unite,
                'stock_system' => $product->stock_actuel,
                'stock_physique' => '______',
                'notes' => '________________________',
            ];
        });
    }
}
