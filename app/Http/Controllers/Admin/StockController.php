<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\StockExit;
use App\Models\StockMovement;
use App\Models\StockAlert;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX — Vue stock admin avec stats globales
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

        // Stats globales — admin voit tout
        $stats = [
            'total'         => Product::count(),
            'faible'        => Product::where('stock_actuel', '>', 0)
                ->whereColumn('stock_actuel', '<=', 'stock_minimum')
                ->count(),
            'rupture'       => Product::where('stock_actuel', '<=', 0)->count(),
            'valeur'        => Product::sum(DB::raw('stock_actuel * prix_achat')),
            // Stats mouvements du jour
            'entrees_jour'  => StockMovement::where('type_mouvement', 'entree')
                ->whereDate('created_at', today())
                ->sum('quantite_mouvement'),
            'sorties_jour'  => StockMovement::where('type_mouvement', 'sortie')
                ->whereDate('created_at', today())
                ->sum('quantite_mouvement'),
            'alertes'       => StockAlert::where('resolu', false)->count(),
        ];

        $alertes = StockAlert::with('product')
            ->where('resolu', false)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.stock.index', compact(
            'products',
            'categories',
            'stats',
            'alertes'
        ));
    }

    // ──────────────────────────────────────────────────────────
    // SHOW — Détail produit + historique complet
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

        return view('admin.stock.show', compact('product', 'movements', 'alertes'));
    }

    // ──────────────────────────────────────────────────────────
    // HISTORY — Historique global (tous mouvements + filtres)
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

        if ($request->filled('user_id')) {
            $query->byUser($request->user_id);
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
        $users     = User::orderBy('name')->get(); // admin peut filtrer par utilisateur

        return view('admin.stock.history', compact('movements', 'products', 'users'));
    }

    // ──────────────────────────────────────────────────────────
    // ADJUST — Ajustement stock (admin peut tout ajuster)
    // ──────────────────────────────────────────────────────────
    public function adjust(Request $request, Product $product)
    {
        $request->validate([
            'nouveau_stock' => 'required|integer|min:0',
            'motif'         => 'required|string|max:255',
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
    // THRESHOLD — Modifier le seuil minimum d'un produit
    // (Admin uniquement)
    // ──────────────────────────────────────────────────────────
    public function updateThreshold(Request $request, Product $product)
    {
        $request->validate([
            'stock_minimum' => 'required|integer|min:0',
        ], [
            'stock_minimum.required' => 'Le seuil minimum est obligatoire.',
            'stock_minimum.min'      => 'Le seuil ne peut pas être négatif.',
        ]);

        $product->update(['stock_minimum' => $request->stock_minimum]);

        // Recalculer les alertes avec le nouveau seuil
        $product->refresh();
        if ($product->isInAlert()) {
            $product->checkAndCreateAlert();
        } else {
            $this->resolveAlertsIfNeeded($product);
        }

        return back()->with('success', "Seuil de « {$product->name} » mis à jour.");
    }

    // ──────────────────────────────────────────────────────────
    // ALERTS — Vue toutes les alertes
    // ──────────────────────────────────────────────────────────
    public function alerts(Request $request)
    {
        $query = StockAlert::with('product')->where('resolu', false);

        if ($request->filled('type')) {
            $query->where('type_alerte', $request->type);
        }

        $alertes = $query->latest()->paginate(20)->withQueryString();

        $enRupture = Product::with('category')
            ->where('stock_actuel', '<=', 0)
            ->orderBy('name')->get();

        $stockFaible = Product::with('category')
            ->where('stock_actuel', '>', 0)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum')
            ->orderBy('stock_actuel')->get();

        $stats = [
            'rupture'       => $enRupture->count(),
            'faible'        => $stockFaible->count(),
            'alertes_total' => StockAlert::where('resolu', false)->count(),
            'resolues'      => StockAlert::where('resolu', true)->count(),
        ];

        return view('admin.stock.alerts', compact(
            'alertes',
            'enRupture',
            'stockFaible',
            'stats'
        ));
    }

    // ──────────────────────────────────────────────────────────
    // RESOLVE ALERT — Résoudre une alerte
    // ──────────────────────────────────────────────────────────
    public function resolveAlert(StockAlert $alert)
    {
        $alert->resolve();
        return back()->with('success', 'Alerte résolue.');
    }

    // ──────────────────────────────────────────────────────────
    // RESOLVE ALL ALERTS — Résoudre toutes les alertes d'un coup
    // (Admin uniquement)
    // ──────────────────────────────────────────────────────────
    public function resolveAllAlerts()
    {
        $count = StockAlert::where('resolu', false)->count();

        StockAlert::where('resolu', false)->update([
            'resolu'          => true,
            'date_resolution' => now(),
        ]);

        return back()->with('success', "{$count} alerte(s) résolue(s).");
    }

    // ──────────────────────────────────────────────────────────
    // DELETE MOVEMENT — Supprimer un mouvement (Admin uniquement)
    // ──────────────────────────────────────────────────────────
    public function destroyMovement(StockMovement $movement)
    {
        // Annuler l'effet du mouvement sur le stock
        DB::transaction(function () use ($movement) {
            $product = $movement->product;

            if ($movement->type_mouvement === 'entree') {
                $product->decrement('stock_actuel', $movement->quantite_mouvement);
            } elseif ($movement->type_mouvement === 'sortie') {
                $product->increment('stock_actuel', $movement->quantite_mouvement);
            }
            // ajustement : on remet à quantite_avant
            if ($movement->type_mouvement === 'ajustement') {
                $product->update(['stock_actuel' => $movement->quantite_avant]);
            }

            $movement->delete();
        });

        return back()->with('success', 'Mouvement supprimé et stock annulé.');
    }

    // ──────────────────────────────────────────────────────────
    // PRIVÉ — Résoudre alertes si stock OK
    // ──────────────────────────────────────────────────────────
    private function resolveAlertsIfNeeded(Product $product): void
    {
        if (! $product->isInAlert()) {
            StockAlert::where('product_id', $product->id)
                ->where('resolu', false)
                ->get()
                ->each(fn($alert) => $alert->resolve());
        }
    }
}
