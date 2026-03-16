<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ✅ Plus de __construct avec middleware() — supprimé dans Laravel 12
    // L'auth est géré dans web.php via Route::middleware(['auth'])

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('stock_status')) {
            match ($request->stock_status) {
                'low' => $query->where('stock_actuel', '>', 0)->whereColumn('stock_actuel', '<=', 'stock_minimum'),
                'out' => $query->where('stock_actuel', '<=', 0),
                'in'  => $query->whereColumn('stock_actuel', '>', 'stock_minimum'),
                default => null,
            };
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(
                fn($q) =>
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('code_barre', 'like', "%{$s}%")
            );
        }

        $products   = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('gestionnaire.products.index', compact('products', 'categories'));
    }
}
