<?php

namespace App\Http\Controllers\Caissier;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::where('cashier_id', auth()->id())
            ->latest()
            ->paginate(20);

        // Stats pour la vue
        $statsToday = Sale::where('cashier_id', auth()->id())
            ->whereDate('created_at', today())
            ->sum('total_amount');
        $statsMonth = Sale::where('cashier_id', auth()->id())
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');
        $statsTotal = Sale::where('cashier_id', auth()->id())->count();

        return view('caissier.sales.index', compact('sales', 'statsToday', 'statsMonth', 'statsTotal'));
    }

    public function create()
    {
        $products = Product::with('category')
            ->where('stock_actuel', '>', 0)
            ->orderBy('name')
            ->get();

        return view('caissier.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|json',
            'customer_name'  => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
        ], [
            'items.required' => 'Le panier est vide.',
            'items.json'     => 'Données panier invalides.',
        ]);

        $items = json_decode($request->items, true);

        if (empty($items)) {
            return back()->with('error', 'Ajoutez au moins un article.');
        }

        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                return back()->with('error', "Produit introuvable.");
            }
            if ($product->stock_actuel < $item['quantity']) {
                return back()->with(
                    'error',
                    "Stock insuffisant pour « {$product->name} ». Disponible : {$product->stock_actuel}"
                );
            }
        }

        try {
            \DB::transaction(function () use ($request, $items) {

                $totalAmount = collect($items)->sum('total');

                $sale = Sale::create([
                    'cashier_id'     => auth()->id(),
                    'customer_name'  => $request->customer_name ?? 'Client anonyme',
                    'customer_phone' => $request->customer_phone,
                    'total_amount'   => $totalAmount,
                    'items_count'    => count($items),
                ]);

                foreach ($items as $item) {
                    $product = Product::findOrFail($item['product_id']);

                    $sale->items()->create([
                        'product_id' => $item['product_id'],
                        'quantity'   => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total'      => $item['total'],
                    ]);

                    $product->updateStock($item['quantity'], 'sortie');

                    $product->refresh();
                    if ($product->isInAlert()) {
                        $product->checkAndCreateAlert();
                    }
                }

                session(['last_sale_id' => $sale->id]);

                // ✅ Logger la vente
                ActivityLog::log(
                    'create',
                    'ventes',
                    "Vente #{$sale->id} — Client : " . ($request->customer_name ?? 'Anonyme') .
                        " — Montant : " . number_format($totalAmount, 0, ',', ' ') . " FCFA" .
                        " — " . count($items) . " article(s)",
                    $sale
                );
            });

            return redirect()
                ->route('caissier.sales.show', session('last_sale_id'))
                ->with('success', 'Vente enregistrée avec succès !');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        if ($sale->cashier_id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas accéder à cette vente.');
        }

        $sale->load('items.product');

        // ✅ Logger la consultation
        ActivityLog::log(
            'view',
            'ventes',
            "Consultation vente #{$sale->id} — " . number_format($sale->total_amount, 0, ',', ' ') . " FCFA",
            $sale
        );

        return view('caissier.sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if ($sale->cashier_id !== auth()->id()) {
            abort(403);
        }

        $saleId     = $sale->id;
        $saleAmount = $sale->total_amount;

        \DB::transaction(function () use ($sale) {
            foreach ($sale->items as $item) {
                $item->product?->increment('stock_actuel', $item->quantity);
            }
            $sale->delete();
        });

        // ✅ Logger l'annulation
        ActivityLog::log(
            'delete',
            'ventes',
            "Annulation vente #{$saleId} — " . number_format($saleAmount, 0, ',', ' ') . " FCFA — Stock restauré"
        );

        return redirect()
            ->route('caissier.sales.index')
            ->with('success', 'Vente annulée et stock restauré.');
    }
}
