@extends('layouts.app')

@section('title', 'Gestion des Produits')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-boxes mr-3 text-blue-600"></i>Gestion des Produits
            </h1>
            <p class="text-gray-500 mt-1">Gérez votre catalogue de produits</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Ajouter un Produit
        </a>
    </div>

    {{-- ── Stats ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total Produits</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <p class="text-sm text-gray-500">Stock Critique</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['rupture'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500">Stock Bas</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['faible'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Valeur Totale</p>
            <p class="text-lg font-bold text-green-600">{{ number_format($stats['valeur'], 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    {{-- ── Filtres ──────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('admin.products') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="text-xs text-gray-500 font-medium block mb-1">Rechercher</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou code barre..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="min-w-44">
                <label class="text-xs text-gray-500 font-medium block mb-1">Catégorie</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-36">
                <label class="text-xs text-gray-500 font-medium block mb-1">Statut stock</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="normal" {{ request('status') === 'normal'  ? 'selected' : '' }}>Normal</option>
                    <option value="faible" {{ request('status') === 'faible'  ? 'selected' : '' }}>Stock bas</option>
                    <option value="rupture" {{ request('status') === 'rupture' ? 'selected' : '' }}>Rupture</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-search mr-1"></i>Rechercher
                </button>
                <a href="{{ route('admin.products') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- ── Tableau ───────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">P. Achat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">P. Vente</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $product->unite }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-gray-500">
                            {{ $product->code_barre ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">
                            {{ number_format($product->prix_achat, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">
                            {{ number_format($product->prix_vente, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-lg
                                {{ $product->stock_actuel <= 0 ? 'text-red-600' :
                                   ($product->stock_actuel <= $product->stock_minimum ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $product->stock_actuel }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->stock_actuel <= 0) <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Rupture</span>
                                @elseif($product->stock_actuel <= $product->stock_minimum)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Bas</span>
                                    @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Normal</span>
                                    @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-yellow-600 hover:text-yellow-800" title="Modifier">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Supprimer « {{ $product->name }} » ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-box-open text-5xl mb-3 block"></i>
                            <p class="font-medium">Aucun produit trouvé</p>
                            <a href="{{ route('admin.products.create') }}" class="inline-block mt-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                                + Créer le premier produit
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-6 py-4 border-t">{{ $products->links() }}</div>
        @endif
    </div>
</div>
@endsection
