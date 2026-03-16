<?php

namespace App\Http\Controllers\Caissier;

use App\Http\Controllers\Controller;

use App\Models\StockExit;
use App\Models\StockExitDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockExitController extends Controller
{
    public function index()
    {
        $exits = StockExit::with('user')
            ->orderBy('date_sortie', 'desc')
            ->paginate(20);

        return view('stock-exits.index', compact('exits'));
    }

    public function create()
    {
        $products = Product::where('stock_actuel', '>', 0)
            ->with('category')
            ->get();
        $numeroFacture = StockExit::generateNumero();

        return view('stock-exits.create', compact('products', 'numeroFacture'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_sortie' => 'required|date',
            'type_sortie' => 'required|in:vente,perte,retour,don',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantite' => 'required|integer|min:1',
            'products.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Vérifier la disponibilité du stock pour tous les produits
            foreach ($request->products as $productData) {
                $product = Product::find($productData['product_id']);
                if ($product->stock_actuel < $productData['quantite']) {
                    throw new \Exception("Stock insuffisant pour le produit: {$product->name}. Stock disponible: {$product->stock_actuel}");
                }
            }

            // Créer la sortie de stock
            $exit = StockExit::create([
                'user_id' => auth()->id(),
                'numero_facture' => StockExit::generateNumero(),
                'date_sortie' => $request->date_sortie,
                'type_sortie' => $request->type_sortie,
                'statut' => 'valide',
                'notes' => $request->notes,
            ]);

            // Ajouter les détails et mettre à jour les stocks
            foreach ($request->products as $productData) {
                $sousTotal = $productData['quantite'] * $productData['prix_unitaire'];

                // Créer le détail
                StockExitDetail::create([
                    'stock_exit_id' => $exit->id,
                    'product_id' => $productData['product_id'],
                    'quantite' => $productData['quantite'],
                    'prix_unitaire' => $productData['prix_unitaire'],
                    'sous_total' => $sousTotal,
                ]);

                // Mettre à jour le stock
                $product = Product::find($productData['product_id']);
                $product->updateStock($productData['quantite'], 'sortie');

                // Vérifier et créer une alerte si nécessaire
                $product->checkAndCreateAlert();
            }

            // Calculer le montant total
            $exit->calculateTotal();

            DB::commit();

            return redirect()->route('stock-exits.show', $exit)
                ->with('success', 'Sortie de stock enregistrée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function show(StockExit $stockExit)
    {
        $stockExit->load(['user', 'details.product']);
        return view('stock-exits.show', compact('stockExit'));
    }
}
