<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'   => Product::count(),
            'faible'  => Product::where('stock_actuel', '>', 0)
                ->whereColumn('stock_actuel', '<=', 'stock_minimum')
                ->count(),
            'rupture' => Product::where('stock_actuel', '<=', 0)->count(),
            'valeur'  => Product::sum(DB::raw('stock_actuel * prix_achat')),
            'alertes' => \App\Models\StockAlert::where('resolu', false)->count(),
        ];

        $mouvementsRecents = StockMovement::select(
            'id',
            'product_id',
            'user_id',
            'type_mouvement',
            'quantite_mouvement',
            'created_at'
        )
            ->with([
                'product:id,name',
                'user:id,name',
            ])
            ->latest()
            ->limit(5)
            ->get();

        $produitsAlerte = Product::select(
            'id',
            'name',
            'stock_actuel',
            'stock_minimum',
            'category_id'
        )
            ->with('category:id,name')
            ->where(function ($q) {
                $q->where('stock_actuel', '<=', 0)
                    ->orWhereColumn('stock_actuel', '<=', 'stock_minimum');
            })
            ->orderBy('stock_actuel')
            ->limit(5)
            ->get();

        // Partager nbAlertes avec le layout
        view()->share('nbAlertes', $stats['alertes']);

        return view('gestionnaire.dashboard', compact(
            'stats',
            'mouvementsRecents',
            'produitsAlerte'
        ));
    }
}
