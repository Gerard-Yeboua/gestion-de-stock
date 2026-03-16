@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.categories.index') }}" class="text-purple-600 hover:text-purple-800 flex items-center gap-2 mb-4">
                <i class="fas fa-arrow-left"></i>
                Retour aux catégories
            </a>
            <h1 class="text-4xl font-bold text-gray-800">
                <i class="fas fa-folder mr-3 text-purple-600"></i>{{ $category->name }}
            </h1>
            <p class="text-gray-600 mt-2">{{ $category->description ?? 'Aucune description' }}</p>
        </div>
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300 flex items-center gap-2">
            <i class="fas fa-edit"></i>
            Modifier
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Produits</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_products'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-1">Dans cette catégorie</p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-boxes text-3xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Stock -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Stock Total</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_stock'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-1">Unités en stock</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-warehouse text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Stock Value -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Valeur Stock</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['stock_value'] ?? 0, 0, ',', ' ') }} FCFA</p>
                    <p class="text-sm text-gray-500 mt-1">Valeur totale</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-coins text-3xl text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Stock Bas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['low_stock_count'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-1">Produits à réapprovisionner</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-4">
                    <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <div class="p-6 border-b-2 border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-list mr-2 text-blue-600"></i>Produits dans cette Catégorie
            </h2>
        </div>

        @if($category->products()->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Produit</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Code Barre</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Stock Actuel</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Stock Min</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Prix Achat</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Prix Vente</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Marge</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Statut</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($category->products()->latest()->get() as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">ID: {{ $product->id }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $product->code_barre }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1
                                @if($product->stock_actuel <= 0) bg-red-100 text-red-800
                                @elseif($product->stock_actuel < 10) bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif
                                rounded-full text-xs font-semibold">
                                {{ $product->stock_actuel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                            {{ $product->stock_minimum ?? 5 }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">
                            {{ number_format($product->prix_achat ?? 0, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-bold text-green-600">
                            {{ number_format($product->prix_vente ?? 0, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            @php
                            $marge = (($product->prix_vente - $product->prix_achat) / $product->prix_achat * 100) ?? 0;
                            @endphp
                            <span class="font-semibold
                                @if($marge >= 30) text-green-600
                                @elseif($marge >= 20) text-blue-600
                                @else text-orange-600
                                @endif">
                                {{ number_format($marge, 1) }}%
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($product->stock_actuel <= 0) bg-red-100 text-red-800
                                @elseif($product->stock_actuel < 10) bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif">
                                @if($product->stock_actuel <= 0) Rupture @elseif($product->stock_actuel < 10) Bas @else Bon @endif </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded transition" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.products.show', $product->id) }}" class="bg-green-100 hover:bg-green-200 text-green-600 p-2 rounded transition" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-600 text-lg mb-6">Aucun produit dans cette catégorie</p>
            <a href="{{ route('admin.products.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                Ajouter un Produit
            </a>
        </div>
        @endif
    </div>

    <!-- Category Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Description complète -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-file-alt mr-2 text-blue-600"></i>Description Complète
            </h3>
            <p class="text-gray-700 leading-relaxed">
                {{ $category->description ?? 'Aucune description fournie pour cette catégorie.' }}
            </p>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-bolt mr-2 text-yellow-600"></i>Actions Rapides
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg text-center transition block">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>
                <a href="{{ route('admin.products.create') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-center transition block">
                    <i class="fas fa-plus-circle mr-2"></i>Ajouter Produit
                </a>
                <a href="{{ route('admin.categories.index') }}" class="w-full bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-lg text-center transition block">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
