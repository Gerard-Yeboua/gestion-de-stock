<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX
    // ──────────────────────────────────────────────────────────
    public function index()
    {
        $categories = Category::withCount('products')
            ->latest()
            ->paginate(15);

        // Ajouter stats stock par catégorie
        $categories->each(function ($cat) {
            $cat->stock_total = Product::where('category_id', $cat->id)->sum('stock_actuel');
            $cat->valeur_stock = Product::where('category_id', $cat->id)
                ->selectRaw('SUM(stock_actuel * prix_achat) as total')
                ->value('total') ?? 0;
        });

        $totalCategories = Category::count();
        $totalProduits   = Product::count();

        return view('admin.categories.index', compact(
            'categories',
            'totalCategories',
            'totalProduits'
        ));
    }

    // ──────────────────────────────────────────────────────────
    // CREATE
    // ──────────────────────────────────────────────────────────
    public function create()
    {
        return view('admin.categories.create');
    }

    // ──────────────────────────────────────────────────────────
    // STORE
    // ──────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique'   => 'Cette catégorie existe déjà.',
        ]);

        Category::create([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Catégorie « {$request->name} » créée avec succès.");
    }

    // ──────────────────────────────────────────────────────────
    // SHOW
    // ──────────────────────────────────────────────────────────
    public function show(Category $category)
    {
        $products = Product::where('category_id', $category->id)
            ->orderBy('name')
            ->paginate(10);

        $stats = [
            'total'   => $products->total(),
            'stock'   => Product::where('category_id', $category->id)->sum('stock_actuel'),
            'valeur'  => Product::where('category_id', $category->id)
                ->sum(DB::raw('stock_actuel * prix_achat')),
            'rupture' => Product::where('category_id', $category->id)
                ->where('stock_actuel', '<=', 0)->count(),
        ];

        return view('admin.categories.show', compact('category', 'products', 'stats'));
    }

    // ──────────────────────────────────────────────────────────
    // EDIT
    // ──────────────────────────────────────────────────────────
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // ──────────────────────────────────────────────────────────
    // UPDATE
    // ──────────────────────────────────────────────────────────
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique'   => 'Ce nom est déjà utilisé.',
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Catégorie « {$category->name} » modifiée avec succès.");
    }

    // ──────────────────────────────────────────────────────────
    // DESTROY
    // ──────────────────────────────────────────────────────────
    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with(
                'error',
                "Impossible de supprimer « {$category->name} » : elle contient des produits."
            );
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Catégorie « {$name} » supprimée.");
    }
}
