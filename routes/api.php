<?php

use App\Models\Product;
use App\Models\StockAlert;
use App\Models\StockExit;
use App\Models\StockExitDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpSpreadsheet\Calculation\Category;







/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route de test
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API fonctionne correctement',
        'version' => '1.0',
    ]);
});

/*
|--------------------------------------------------------------------------
| Routes API authentifiées (Laravel Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Informations de l'utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    /*
    |--------------------------------------------------------------------------
    | API Produits
    |--------------------------------------------------------------------------
    */
    Route::prefix('products')->group(function () {
        // Liste des produits
        Route::get('/', function () {
            return \App\Models\Product::with('category')->paginate(20);
        });

        // Détails d'un produit
        Route::get('/{product}', function (\App\Models\Product $product) {
            return $product->load('category');
        });

        // Recherche par code-barres
        Route::get('/barcode/{barcode}', function ($barcode) {
            $product = \App\Models\Product::with('category')
                ->where('code_barre', $barcode)
                ->first();

            if (!$product) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Produit non trouvé',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'product' => $product,
            ]);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | API Sorties de stock (Ventes)
    |--------------------------------------------------------------------------
    */
    Route::prefix('stock-exits')->group(function () {
        // Liste des sorties
        Route::get('/', function () {
            return \App\Models\StockExit::with(['user', 'details.product'])
                ->latest('date_sortie')
                ->paginate(20);
        });

        // Créer une sortie (vente)
        Route::post('/', function (Request $request) {
            $validated = $request->validate([
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.quantite' => 'required|integer|min:1',
                'type_sortie' => 'nullable|in:vente,perte,retour,don',
            ]);

            try {
                DB::beginTransaction();

                $exit = \App\Models\StockExit::create([
                    'user_id' => auth()->id(),
                    'numero_facture' => \App\Models\StockExit::generateNumero(),
                    'date_sortie' => now(),
                    'type_sortie' => $validated['type_sortie'] ?? 'vente',
                    'statut' => 'valide',
                ]);

                foreach ($validated['products'] as $productData) {
                    $product = \App\Models\Product::find($productData['product_id']);

                    if (!$product->hasStock($productData['quantite'])) {
                        throw new \Exception("Stock insuffisant pour {$product->name}");
                    }

                    \App\Models\StockExitDetail::create([
                        'stock_exit_id' => $exit->id,
                        'product_id' => $product->id,
                        'quantite' => $productData['quantite'],
                        'prix_unitaire' => $product->prix_vente,
                        'sous_total' => $productData['quantite'] * $product->prix_vente,
                    ]);

                    $product->updateStock($productData['quantite'], 'sortie', $exit->numero_facture);
                    $product->checkAndCreateAlert();
                }

                $exit->calculateTotal();

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Vente enregistrée avec succès',
                    'exit' => $exit->load('details.product'),
                ], 201);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ], 400);
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | API Statistiques
    |--------------------------------------------------------------------------
    */
    Route::get('/stats', function () {
        return response()->json([
            'status' => 'success',
            'stats' => [
                'total_products' => \App\Models\Product::count(),
                'low_stock_count' => \App\Models\Product::lowStock()->count(),
                'out_of_stock_count' => \App\Models\Product::outOfStock()->count(),
                'today_sales' => \App\Models\StockExit::today()->ventes()->valide()->sum('montant_total'),
                'today_sales_count' => \App\Models\StockExit::today()->ventes()->valide()->count(),
            ],
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | API Alertes
    |--------------------------------------------------------------------------
    */
    Route::get('/alerts', function () {
        $alerts = \App\Models\StockAlert::with('product')
            ->unresolved()
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'alerts' => $alerts,
        ]);
    });
});

/*
|--------------------------------------------------------------------------
| Routes API publiques (sans authentification)
|--------------------------------------------------------------------------
*/

// Exemple : Liste des catégories (public)
Route::get('/categories', function () {
    return \App\Models\Category::all();
});
