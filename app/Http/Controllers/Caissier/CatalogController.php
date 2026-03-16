<?php

namespace App\Http\Controllers\Caissier;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX — Catalogue produits disponibles pour le caissier
    // ──────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('stock_actuel', '>', 0); // Seulement les produits en stock

        // Recherche par nom ou code barre
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code_barre', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products   = $query->orderBy('name')->paginate(16)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // Nombre total de produits disponibles
        $totalDisponibles = Product::where('stock_actuel', '>', 0)->count();

        return view('caissier.catalog.index', compact(
            'products',
            'categories',
            'totalDisponibles'
        ));
    }

    // ──────────────────────────────────────────────────────────
    //  Détail d'un produit (pour vérifier avant de vendre)
    // ──────────────────────────────────────────────────────────
    public function show(Product $product)
    {
        // Vérifier que le produit est disponible
        abort_if($product->stock_actuel <= 0, 404, 'Produit non disponible.');

        $product->load('category');

        return view('caissier.catalog.show', compact('product'));
    }
}
