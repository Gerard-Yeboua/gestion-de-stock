<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockEntryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,gestionnaire');
    }

    public function index(Request $request)
    {
        $query = StockEntry::with(['supplier', 'user']);

        // Filtrage par fournisseur
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrage par période
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->dateRange($request->date_debut, $request->date_fin);
        }

        // Recherche par numéro de bon
        if ($request->filled('search')) {
            $query->where('numero_bon', 'LIKE', "%{$request->search}%");
        }

        $entries = $query->latest('date_entree')->paginate(20);
        $suppliers = Supplier::all();

        return view('gestionnaire.stock-entries.index', compact('entries', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::with('category')->inStock()->orWhere('stock_actuel', 0)->get();
        $numeroBon = StockEntry::generateNumero();

        return view('gestionnaire.stock-entries.create', compact('suppliers', 'products', 'numeroBon'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'date_entree' => 'required|date',
            'notes' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantite' => 'required|integer|min:1',
            'products.*.prix_unitaire' => 'required|numeric|min:0',
            'products.*.date_expiration' => 'nullable|date|after:today',
        ]);

        try {
            DB::beginTransaction();

            // Créer l'entrée de stock
            $entry = StockEntry::create([
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
                'numero_bon' => StockEntry::generateNumero(),
                'date_entree' => $request->date_entree,
                'statut' => 'valide',
                'notes' => $request->notes,
            ]);

            // Ajouter les détails et mettre à jour les stocks
            foreach ($request->products as $productData) {
                $sousTotal = $productData['quantite'] * $productData['prix_unitaire'];

                // Créer le détail
                StockEntryDetail::create([
                    'stock_entry_id' => $entry->id,
                    'product_id' => $productData['product_id'],
                    'quantite' => $productData['quantite'],
                    'prix_unitaire' => $productData['prix_unitaire'],
                    'sous_total' => $sousTotal,
                    'date_expiration' => $productData['date_expiration'] ?? null,
                ]);

                // Mettre à jour le stock
                $product = Product::find($productData['product_id']);
                $product->updateStock($productData['quantite'], 'entree', $entry->numero_bon);

                // Mettre à jour le prix d'achat si différent
                if ($product->prix_achat != $productData['prix_unitaire']) {
                    $product->prix_achat = $productData['prix_unitaire'];
                    $product->save();
                }
            }

            // Calculer le montant total
            $entry->calculateTotal();

            DB::commit();

            return redirect()->route('gestionnaire.stock-entries.show', $entry)
                ->with('success', 'Entrée de stock enregistrée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show(StockEntry $stockEntry)
    {
        $stockEntry->load(['supplier', 'user', 'details.product.category']);
        return view('gestionnaire.stock-entries.show', compact('stockEntry'));
    }

    public function print(StockEntry $stockEntry)
    {
        $stockEntry->load(['supplier', 'user', 'details.product']);
        return view('gestionnaire.stock-entries.print', compact('stockEntry'));
    }

    public function cancel(StockEntry $stockEntry)
    {
        try {
            $stockEntry->cancel();
            return back()->with('success', 'Entrée de stock annulée avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
