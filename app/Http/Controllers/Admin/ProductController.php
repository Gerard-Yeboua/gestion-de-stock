<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX
    // ──────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(
                fn($q) =>
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('code_barre', 'like', "%{$s}%")
            );
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'rupture' => $query->where('stock_actuel', '<=', 0),
                'faible'  => $query->where('stock_actuel', '>', 0)->whereColumn('stock_actuel', '<=', 'stock_minimum'),
                'normal'  => $query->whereColumn('stock_actuel', '>', 'stock_minimum'),
                default   => null,
            };
        }

        $products   = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total'   => Product::count(),
            'rupture' => Product::where('stock_actuel', '<=', 0)->count(),
            'faible'  => Product::where('stock_actuel', '>', 0)->whereColumn('stock_actuel', '<=', 'stock_minimum')->count(),
            'valeur'  => Product::sum(DB::raw('stock_actuel * prix_achat')),
        ];

        return view('admin.products.index', compact('products', 'categories', 'stats'));
    }

    // ──────────────────────────────────────────────────────────
    // CREATE
    // ──────────────────────────────────────────────────────────
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    // ──────────────────────────────────────────────────────────
    // STORE
    // ──────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'code_barre'    => 'nullable|string|max:100|unique:products,code_barre',
            'description'   => 'nullable|string',
            'prix_achat'    => 'required|numeric|min:0',
            'prix_vente'    => 'required|numeric|min:0',
            'stock_actuel'  => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'unite'         => 'required|string|max:50',
            'image'         => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()
            ->route('admin.products')
            ->with('success', "Produit « {$request->name} » créé avec succès.");
    }

    // ──────────────────────────────────────────────────────────
    // SHOW
    // ──────────────────────────────────────────────────────────
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    // ──────────────────────────────────────────────────────────
    // EDIT
    // ──────────────────────────────────────────────────────────
    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // ──────────────────────────────────────────────────────────
    // UPDATE
    // ──────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'code_barre'    => 'nullable|string|max:100|unique:products,code_barre,' . $id,
            'description'   => 'nullable|string',
            'prix_achat'    => 'required|numeric|min:0',
            'prix_vente'    => 'required|numeric|min:0',
            'stock_actuel'  => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'unite'         => 'required|string|max:50',
            'image'         => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products')
            ->with('success', "Produit « {$product->name} » modifié avec succès.");
    }

    // ──────────────────────────────────────────────────────────
    // DESTROY
    // ──────────────────────────────────────────────────────────
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products')
            ->with('success', "Produit « {$name} » supprimé.");
    }
}