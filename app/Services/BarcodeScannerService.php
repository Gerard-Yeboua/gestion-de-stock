<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class BarcodeScannerService
{
    /**
     * Rechercher un produit par code-barres
     */
    public function findProductByBarcode($barcode)
    {
        // Nettoyer le code-barres
        $barcode = $this->cleanBarcode($barcode);

        if (empty($barcode)) {
            return null;
        }

        // Chercher dans le cache d'abord pour optimiser
        $cacheKey = "barcode_product_{$barcode}";

        $product = Cache::remember($cacheKey, 3600, function () use ($barcode) {
            return Product::with('category')
                ->where('code_barre', $barcode)
                ->first();
        });

        if ($product) {
            Log::info('Product found by barcode', [
                'barcode' => $barcode,
                'product_id' => $product->id,
                'product_name' => $product->name,
            ]);
        } else {
            Log::warning('Product not found by barcode', [
                'barcode' => $barcode,
            ]);
        }

        return $product;
    }

    /**
     * Nettoyer le code-barres
     */
    protected function cleanBarcode($barcode)
    {
        // Supprimer les espaces et caractères spéciaux
        $barcode = trim($barcode);
        $barcode = preg_replace('/[^a-zA-Z0-9]/', '', $barcode);

        return $barcode;
    }

    /**
     * Vérifier si un code-barres existe déjà
     */
    public function barcodeExists($barcode, $excludeProductId = null)
    {
        $query = Product::where('code_barre', $barcode);

        if ($excludeProductId) {
            $query->where('id', '!=', $excludeProductId);
        }

        return $query->exists();
    }

    /**
     * Générer un code-barres automatique (si pas fourni)
     */
    public function generateBarcode($prefix = '99')
    {
        do {
            // Générer un code-barres EAN-13 valide
            $barcode = $prefix . str_pad(rand(0, 99999999999 - strlen($prefix)), 13 - strlen($prefix), '0', STR_PAD_LEFT);

            // Calculer la clé de contrôle
            $checksum = $this->calculateEAN13Checksum(substr($barcode, 0, 12));
            $barcode = substr($barcode, 0, 12) . $checksum;
        } while ($this->barcodeExists($barcode));

        return $barcode;
    }

    /**
     * Calculer la clé de contrôle EAN-13
     */
    protected function calculateEAN13Checksum($barcode)
    {
        $sum = 0;

        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $barcode[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        $checksum = (10 - ($sum % 10)) % 10;

        return $checksum;
    }

    /**
     * Valider un code-barres EAN-13
     */
    public function validateEAN13($barcode)
    {
        if (strlen($barcode) !== 13) {
            return false;
        }

        if (!ctype_digit($barcode)) {
            return false;
        }

        $checksum = $this->calculateEAN13Checksum(substr($barcode, 0, 12));

        return $checksum == $barcode[12];
    }

    /**
     * Scanner multiple (pour inventaire rapide)
     */
    public function scanMultiple($barcodes)
    {
        $results = [
            'found' => [],
            'not_found' => [],
            'duplicates' => [],
        ];

        $scannedBarcodes = [];

        foreach ($barcodes as $barcode) {
            $barcode = $this->cleanBarcode($barcode);

            // Vérifier les doublons dans le scan
            if (in_array($barcode, $scannedBarcodes)) {
                $results['duplicates'][] = $barcode;
                continue;
            }

            $scannedBarcodes[] = $barcode;

            $product = $this->findProductByBarcode($barcode);

            if ($product) {
                $results['found'][] = [
                    'barcode' => $barcode,
                    'product' => $product,
                ];
            } else {
                $results['not_found'][] = $barcode;
            }
        }

        return $results;
    }

    /**
     * Ajouter un produit au panier via scan
     */
    public function addToCart($barcode, $quantity = 1)
    {
        $product = $this->findProductByBarcode($barcode);

        if (!$product) {
            return [
                'success' => false,
                'message' => 'Produit non trouvé',
                'barcode' => $barcode,
            ];
        }

        if (!$product->hasStock($quantity)) {
            return [
                'success' => false,
                'message' => "Stock insuffisant. Stock disponible: {$product->stock_actuel}",
                'product' => $product,
            ];
        }

        // Ajouter au panier (session)
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantite'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'code_barre' => $product->code_barre,
                'prix_unitaire' => $product->prix_vente,
                'quantite' => $quantity,
            ];
        }

        session(['cart' => $cart]);

        Log::info('Product added to cart via scan', [
            'barcode' => $barcode,
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);

        return [
            'success' => true,
            'message' => 'Produit ajouté au panier',
            'product' => $product,
            'quantity' => $quantity,
            'cart' => $cart,
        ];
    }

    /**
     * Obtenir le panier actuel
     */
    public function getCart()
    {
        $cart = session('cart', []);
        $total = 0;

        foreach ($cart as &$item) {
            $item['sous_total'] = $item['prix_unitaire'] * $item['quantite'];
            $total += $item['sous_total'];
        }

        return [
            'items' => $cart,
            'total' => $total,
            'count' => count($cart),
        ];
    }

    /**
     * Vider le panier
     */
    public function clearCart()
    {
        session()->forget('cart');

        Log::info('Cart cleared');
    }

    /**
     * Retirer un produit du panier
     */
    public function removeFromCart($productId)
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);

            Log::info('Product removed from cart', [
                'product_id' => $productId,
            ]);

            return true;
        }

        return false;
    }

    /**
     * Mettre à jour la quantité dans le panier
     */
    public function updateCartQuantity($productId, $quantity)
    {
        $cart = session('cart', []);

        if (!isset($cart[$productId])) {
            return false;
        }

        $product = Product::find($productId);

        if (!$product || !$product->hasStock($quantity)) {
            return [
                'success' => false,
                'message' => 'Stock insuffisant',
            ];
        }

        $cart[$productId]['quantite'] = $quantity;
        session(['cart' => $cart]);

        Log::info('Cart quantity updated', [
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);

        return [
            'success' => true,
            'cart' => $cart,
        ];
    }

    /**
     * Valider le panier et créer une sortie
     */
    public function checkoutCart($userId)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return [
                'success' => false,
                'message' => 'Le panier est vide',
            ];
        }

        try {
            DB::beginTransaction();

            // Créer la sortie de stock
            $exit = \App\Models\StockExit::create([
                'user_id' => $userId,
                'numero_facture' => \App\Models\StockExit::generateNumero(),
                'date_sortie' => now(),
                'type_sortie' => 'vente',
                'statut' => 'valide',
            ]);

            // Ajouter les détails
            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);

                if (!$product->hasStock($item['quantite'])) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                // Créer le détail
                \App\Models\StockExitDetail::create([
                    'stock_exit_id' => $exit->id,
                    'product_id' => $product->id,
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'sous_total' => $item['quantite'] * $item['prix_unitaire'],
                ]);

                // Mettre à jour le stock
                $product->updateStock($item['quantite'], 'sortie', $exit->numero_facture);
                $product->checkAndCreateAlert();
            }

            // Calculer le total
            $exit->calculateTotal();

            DB::commit();

            // Vider le panier
            $this->clearCart();

            Log::info('Cart checkout successful', [
                'exit_id' => $exit->id,
                'items_count' => count($cart),
                'total' => $exit->montant_total,
            ]);

            return [
                'success' => true,
                'exit' => $exit,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Cart checkout failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Recherche rapide pour l'auto-complétion
     */
    public function quickSearch($query, $limit = 10)
    {
        return Product::with('category')
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('code_barre', 'LIKE', "%{$query}%");
            })
            ->inStock()
            ->limit($limit)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code_barre' => $product->code_barre,
                    'prix_vente' => $product->prix_vente,
                    'stock_actuel' => $product->stock_actuel,
                    'category' => $product->category->name ?? 'N/A',
                ];
            });
    }
}
