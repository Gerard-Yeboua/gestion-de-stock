<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\StockMovement;
use App\Models\StockAlert;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX
    // ──────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('status')) {
            match ($request->status) {
                'rupture' => $query->where('stock_actuel', '<=', 0),
                'faible'  => $query->where('stock_actuel', '>', 0)
                    ->whereColumn('stock_actuel', '<=', 'stock_minimum'),
                'normal'  => $query->whereColumn('stock_actuel', '>', 'stock_minimum'),
                default   => null,
            };
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code_barre', 'like', "%{$search}%");
            });
        }

        $products   = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total'   => Product::count(),
            'faible'  => Product::where('stock_actuel', '>', 0)
                ->whereColumn('stock_actuel', '<=', 'stock_minimum')
                ->count(),
            'rupture' => Product::where('stock_actuel', '<=', 0)->count(),
            'valeur'  => Product::sum(DB::raw('stock_actuel * prix_achat')),
        ];

        // ✅ Utilise 'resolu' — vrai nom de colonne
        $alertes = StockAlert::with('product')
            ->where('resolu', false)
            ->latest()
            ->take(5)
            ->get();

        return view('gestionnaire.stock.index', compact(
            'products',
            'categories',
            'stats',
            'alertes'
        ));
    }

    // ──────────────────────────────────────────────────────────
    // SHOW
    // ──────────────────────────────────────────────────────────
    public function show(Product $product)
    {
        $product->load('category');

        $movements = StockMovement::with('user')
            ->byProduct($product->id)
            ->latest()
            ->paginate(15);

        $alertes = StockAlert::where('product_id', $product->id)
            ->where('resolu', false)
            ->latest()
            ->get();

        return view('gestionnaire.stock.show', compact('product', 'movements', 'alertes'));
    }

    // ──────────────────────────────────────────────────────────
    // HISTORY
    // ──────────────────────────────────────────────────────────
    public function history(Request $request)
    {
        $query = StockMovement::with(['product', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type_mouvement', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->byProduct($request->product_id);
        }

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->paginate(25)->withQueryString();
        $products  = Product::orderBy('name')->get();

        return view('gestionnaire.stock.history', compact('movements', 'products'));
    }

    // ──────────────────────────────────────────────────────────
    // CREATE
    // ──────────────────────────────────────────────────────────
    public function create()
    {
        $products  = Product::with('category')->orderBy('name')->get();
        $numero    = StockEntry::generateNumero();
        $suppliers = Supplier::orderBy('name')->get();

        return view('gestionnaire.stock.create', compact('products', 'numero', 'suppliers'));
    }

    // ──────────────────────────────────────────────────────────
    // STORE
    // ──────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'               => 'required|exists:suppliers,id',
            'date_entree'               => 'required|date',
            'notes'                     => 'nullable|string|max:500',
            'lignes'                    => 'required|array|min:1',
            'lignes.*.product_id'       => 'required|exists:products,id',
            'lignes.*.quantite'         => 'required|integer|min:1',
            'lignes.*.prix_unitaire'    => 'required|numeric|min:0',
            'lignes.*.date_expiration'  => 'nullable|date|after:today',
        ], [
            'supplier_id.required'           => 'Sélectionnez un fournisseur.',
            'supplier_id.exists'             => 'Fournisseur invalide.',
            'lignes.required'                => 'Ajoutez au moins un produit.',
            'lignes.*.product_id.required'   => 'Sélectionnez un produit.',
            'lignes.*.quantite.min'          => 'La quantité doit être au moins 1.',
            'lignes.*.prix_unitaire.min'     => 'Le prix ne peut pas être négatif.',
            'lignes.*.date_expiration.after' => "La date d'expiration doit être future.",
        ]);

        DB::transaction(function () use ($request) {

            $entry = StockEntry::create([
                'user_id'       => Auth::id(),
                'supplier_id'   => $request->supplier_id,
                'numero_bon'    => StockEntry::generateNumero(),
                'date_entree'   => $request->date_entree,
                'montant_total' => 0,
                'statut'        => 'validé',
                'notes'         => $request->notes,
            ]);

            foreach ($request->lignes as $ligne) {
                $product = Product::findOrFail($ligne['product_id']);

                StockEntryDetail::create([
                    'stock_entry_id'  => $entry->id,
                    'product_id'      => $product->id,
                    'quantite'        => $ligne['quantite'],
                    'prix_unitaire'   => $ligne['prix_unitaire'],
                    'sous_total'      => $ligne['quantite'] * $ligne['prix_unitaire'],
                    'date_expiration' => $ligne['date_expiration'] ?? null,
                ]);

                $product->updateStock($ligne['quantite'], 'entree');

                $this->resolveAlertsIfNeeded($product->fresh());
            }

            $entry->calculateTotal();
        });

        return redirect()
            ->route('gestionnaire.stock')
            ->with('success', 'Entrée de stock enregistrée avec succès.');
    }

    // ──────────────────────────────────────────────────────────
    // ADJUST
    // ──────────────────────────────────────────────────────────
    public function adjust(Request $request, Product $product)
    {
        $request->validate([
            'nouveau_stock' => 'required|integer|min:0',
            'motif'         => 'required|string|max:255',
        ], [
            'nouveau_stock.required' => 'Le nouveau stock est obligatoire.',
            'nouveau_stock.min'      => 'Le stock ne peut pas être négatif.',
            'motif.required'         => "Le motif d'ajustement est obligatoire.",
        ]);

        DB::transaction(function () use ($request, $product) {
            $ancienStock  = $product->stock_actuel;
            $nouveauStock = (int) $request->nouveau_stock;

            StockMovement::create([
                'product_id'         => $product->id,
                'user_id'            => Auth::id(),
                'type_mouvement'     => 'ajustement',
                'quantite_avant'     => $ancienStock,
                'quantite_apres'     => $nouveauStock,
                'quantite_mouvement' => abs($nouveauStock - $ancienStock),
                'reference'          => 'ADJ-' . strtoupper(uniqid()),
                'motif'              => $request->motif,
            ]);

            $product->update(['stock_actuel' => $nouveauStock]);

            $product->refresh();
            if ($product->isInAlert()) {
                $product->checkAndCreateAlert();
            } else {
                $this->resolveAlertsIfNeeded($product);
            }
        });

        return back()->with('success', "Stock de « {$product->name} » ajusté avec succès.");
    }

    // ──────────────────────────────────────────────────────────
    // ALERTS
    // ──────────────────────────────────────────────────────────
    public function alerts()
    {
        $enRupture = Product::with('category')
            ->where('stock_actuel', '<=', 0)
            ->orderBy('name')
            ->get();

        $stockFaible = Product::with('category')
            ->where('stock_actuel', '>', 0)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum')
            ->orderBy('stock_actuel')
            ->get();

        // ✅ Utilise 'resolu' — vrai nom de colonne
        $alertes = StockAlert::with('product')
            ->where('resolu', false)
            ->latest()
            ->get();

        return view('gestionnaire.stock.alerts', compact('enRupture', 'stockFaible', 'alertes'));
    }

    // ──────────────────────────────────────────────────────────
    // RESOLVE ALERT
    // ──────────────────────────────────────────────────────────
    public function resolveAlert(StockAlert $alert)
    {
        $alert->resolve();

        return back()->with('success', 'Alerte marquée comme résolue.');
    }

    // ──────────────────────────────────────────────────────────
    // PRIVÉ — Résoudre les alertes si stock OK
    // ──────────────────────────────────────────────────────────
    private function resolveAlertsIfNeeded(Product $product): void
    {
        if (! $product->isInAlert()) {
            // ✅ Utilise 'resolu' — vrai nom de colonne
            StockAlert::where('product_id', $product->id)
                ->where('resolu', false)
                ->get()
                ->each(fn($alert) => $alert->resolve());
        }
    }
}
