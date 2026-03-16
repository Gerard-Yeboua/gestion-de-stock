@extends('layouts.app')

@section('title', 'Rapports')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-chart-bar mr-3 text-blue-600"></i>Rapports & Statistiques
        </h1>
        <p class="text-gray-500 mt-1">Vue globale de l'activité</p>
    </div>

    {{-- ── Stats globales --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total Produits</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">
                {{ \App\Models\Product::count() }}
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Ventes ce mois</p>
            <p class="text-2xl font-bold text-green-600 mt-1">
                {{ number_format(\App\Models\Sale::whereMonth('created_at', now()->month)->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-purple-500">
            <p class="text-sm text-gray-500">Entrées stock ce mois</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">
                {{ number_format(\App\Models\StockEntry::whereMonth('date_entree', now()->month)->sum('montant_total'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-orange-500">
            <p class="text-sm text-gray-500">Alertes actives</p>
            <p class="text-3xl font-bold text-orange-600 mt-1">
                {{ \App\Models\StockAlert::where('resolu', false)->count() }}
            </p>
        </div>
    </div>

    {{-- ── Ventes par caissier ──────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-users mr-2 text-green-500"></i>Ventes par Caissier (ce mois)
            </h2>
            @php
            $ventesCaissiers = \App\Models\Sale::with('cashier')
            ->whereMonth('created_at', now()->month)
            ->selectRaw('cashier_id, SUM(total_amount) as total, COUNT(*) as nb')
            ->groupBy('cashier_id')
            ->orderByDesc('total')
            ->get();
            @endphp
            @forelse($ventesCaissiers as $vc)
            <div class="flex items-center justify-between py-3 border-b last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-green-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $vc->cashier->name ?? 'Inconnu' }}</p>
                        <p class="text-xs text-gray-500">{{ $vc->nb }} transaction(s)</p>
                    </div>
                </div>
                <p class="font-bold text-green-600">{{ number_format($vc->total, 0, ',', ' ') }} FCFA</p>
            </div>
            @empty
            <p class="text-center text-gray-400 py-6 text-sm">Aucune vente ce mois</p>
            @endforelse
        </div>

        {{-- Top produits vendus --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-star mr-2 text-yellow-500"></i>Top Produits Vendus (ce mois)
            </h2>
            @php
            $topProduits = \Illuminate\Support\Facades\DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereMonth('sales.created_at', now()->month)
            ->selectRaw('products.name, SUM(sale_items.quantity) as qte, SUM(sale_items.total) as total')
            ->groupBy('products.name')
            ->orderByDesc('qte')
            ->limit(8)
            ->get();
            @endphp
            @forelse($topProduits as $tp)
            <div class="flex items-center justify-between py-2 border-b last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $tp->name }}</p>
                    <p class="text-xs text-gray-500">{{ $tp->qte }} unités vendues</p>
                </div>
                <p class="font-semibold text-gray-700">{{ number_format($tp->total, 0, ',', ' ') }} FCFA</p>
            </div>
            @empty
            <p class="text-center text-gray-400 py-6 text-sm">Aucune vente ce mois</p>
            @endforelse
        </div>
    </div>

    {{-- ── Stock par catégorie ──────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-folder mr-2 text-blue-500"></i>Stock par Catégorie
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Produits</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valeur</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Ruptures</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach(\App\Models\Category::withCount('products')->get() as $cat)
                    @php
                    $stockCat = \App\Models\Product::where('category_id', $cat->id)->sum('stock_actuel');
                    $valeurCat = \App\Models\Product::where('category_id', $cat->id)->sum(\Illuminate\Support\Facades\DB::raw('stock_actuel * prix_achat'));
                    $ruptureCat = \App\Models\Product::where('category_id', $cat->id)->where('stock_actuel', '<=', 0)->count();
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-900">{{ $cat->name }}</td>
                            <td class="px-6 py-3 text-center text-sm">{{ $cat->products_count }}</td>
                            <td class="px-6 py-3 text-center text-sm">{{ number_format($stockCat, 0, ',', ' ') }}</td>
                            <td class="px-6 py-3 text-right text-sm font-semibold text-green-600">{{ number_format($valeurCat, 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-3 text-center">
                                @if($ruptureCat > 0)
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">{{ $ruptureCat }}</span>
                                @else
                                <span class="text-green-500 text-xs">✓</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
