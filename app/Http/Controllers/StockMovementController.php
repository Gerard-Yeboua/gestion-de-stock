<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,gestionnaire,caissier');
    }

    public function index(Request $request)
    {
        $query = StockMovement::with(['product.category', 'user']);

        // Filtrage par produit
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filtrage par type
        if ($request->filled('type')) {
            $query->where('type_mouvement', $request->type);
        }

        // Filtrage par période
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->dateRange($request->date_debut . ' 00:00:00', $request->date_fin . ' 23:59:59');
        }

        $movements = $query->latest()->paginate(30);
        $products = Product::orderBy('name')->get();

        return view('stock-movements.index', compact('movements', 'products'));
    }

    public function show(Product $product)
    {
        $movements = StockMovement::with('user')
            ->where('product_id', $product->id)
            ->latest()
            ->paginate(50);

        return view('stock-movements.show', compact('product', 'movements'));
    }
}
