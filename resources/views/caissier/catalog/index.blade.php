@extends('layouts.caissier')

@section('title', 'Catalogue Produits')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-boxes mr-3 text-green-600"></i>Catalogue Produits
            </h1>
            <p class="text-gray-500 mt-1">
                <span class="text-green-600 font-semibold">{{ $totalDisponibles }}</span>
                produit(s) disponible(s) en stock
            </p>
        </div>
        <a href="{{ route('caissier.sales.create') }}" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Nouvelle Vente
        </a>
    </div>

    {{-- ── Barre de recherche + filtres ────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('caissier.catalog') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-64">
                <label class="text-xs text-gray-500 font-medium block mb-1">
                    <i class="fas fa-search mr-1"></i>Rechercher
                </label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom du produit ou code barre..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>
            <div class="min-w-48">
                <label class="text-xs text-gray-500 font-medium block mb-1">Catégorie</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-search mr-1"></i>Chercher
                </button>
                @if(request()->hasAny(['search', 'category_id']))
                <a href="{{ route('caissier.catalog') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-times mr-1"></i>Effacer
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ── Grille produits ──────────────────────────────────── --}}
    @if($products->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition group">
            {{-- Image produit --}}
            <div class="h-40 bg-gray-50 rounded-t-lg flex items-center justify-center overflow-hidden">
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                @else
                <div class="text-center text-gray-300">
                    <i class="fas fa-box text-5xl mb-2 block"></i>
                    <span class="text-xs">Pas d'image</span>
                </div>
                @endif
            </div>

            {{-- Infos produit --}}
            <div class="p-4">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 truncate text-sm">
                            {{ $product->name }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $product->category->name ?? '—' }}
                        </p>
                    </div>
                    {{-- Badge stock --}}
                    <span class="flex-shrink-0 px-2 py-0.5 rounded-full text-xs font-semibold
                        {{ $product->stock_actuel <= $product->stock_minimum
                            ? 'bg-yellow-100 text-yellow-700'
                            : 'bg-green-100 text-green-700' }}">
                        {{ $product->stock_actuel }} {{ $product->unite }}
                    </span>
                </div>

                {{-- Prix de vente --}}
                <p class="text-xl font-bold text-green-600 mb-3">
                    {{ number_format($product->prix_vente, 0, ',', ' ') }} FCFA
                    <span class="text-xs text-gray-400 font-normal">/ {{ $product->unite }}</span>
                </p>

                {{-- Code barre --}}
                @if($product->code_barre)
                <p class="text-xs text-gray-400 font-mono mb-3">
                    <i class="fas fa-barcode mr-1"></i>{{ $product->code_barre }}
                </p>
                @endif

                {{-- Bouton ajouter à la vente --}}
                <a href="{{ route('caissier.sales.create', ['product_id' => $product->id]) }}" class="block w-full text-center bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 rounded-lg transition">
                    <i class="fas fa-cart-plus mr-1"></i>Vendre ce produit
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="flex justify-center mb-8">
        {{ $products->links() }}
    </div>
    @endif

    @else
    {{-- Aucun produit --}}
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-box-open text-gray-300 text-6xl mb-4 block"></i>
        <h2 class="text-xl font-bold text-gray-700 mb-2">
            @if(request()->hasAny(['search', 'category_id']))
            Aucun produit trouvé
            @else
            Aucun produit disponible
            @endif
        </h2>
        <p class="text-gray-500 text-sm">
            @if(request()->hasAny(['search', 'category_id']))
            Essayez une autre recherche ou catégorie.
            @else
            Il n'y a aucun produit en stock pour le moment.
            @endif
        </p>
        @if(request()->hasAny(['search', 'category_id']))
        <a href="{{ route('caissier.catalog') }}" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2 rounded-lg transition">
            Voir tout le catalogue
        </a>
        @endif
    </div>
    @endif

</div>
@endsection
