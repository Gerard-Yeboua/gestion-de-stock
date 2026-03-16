@extends('layouts.gestionnaire')

@section('title', 'Dashboard Gestionnaire')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-warehouse mr-3 text-purple-600"></i>Dashboard Gestionnaire
        </h1>
        <p class="text-gray-600 mt-2">
            Bonjour <strong>{{ auth()->user()->name }}</strong> —
            {{ now()->translatedFormat('l d F Y') }}
        </p>
    </div>

    {{-- ── Stats Cards — toutes les valeurs viennent du controller --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Produits</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">En catalogue</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-boxes text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Stock Bas</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['faible'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Alertes actives</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-4">
                    <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rupture Stock</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $stats['rupture'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Produits épuisés</p>
                </div>
                <div class="bg-red-100 rounded-full p-4">
                    <i class="fas fa-times-circle text-3xl text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Valeur Stock</p>
                    <p class="text-xl font-bold text-green-600 mt-2">
                        {{ number_format($stats['valeur'], 0, ',', ' ') }} FCFA
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Inventaire total</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-coins text-3xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Actions rapides + Mouvements récents ────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-bolt mr-2 text-yellow-600"></i>Actions Rapides
            </h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('gestionnaire.stock') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-warehouse text-3xl text-blue-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Gestion du Stock</span>
                </a>
                <a href="{{ route('gestionnaire.stock.create') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-arrow-down text-3xl text-green-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Nouvelle Entrée</span>
                </a>
                <a href="{{ route('gestionnaire.stock.history') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                    <i class="fas fa-history text-3xl text-purple-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Historique</span>
                </a>
                <a href="{{ route('gestionnaire.stock.alerts') }}" class="flex flex-col items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition">
                    <i class="fas fa-bell text-3xl text-red-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Alertes</span>
                </a>
            </div>
        </div>

        {{-- Mouvements récents — données du controller --}}
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-history mr-2 text-blue-600"></i>Mouvements Récents
                </h2>
                <a href="{{ route('gestionnaire.stock.history') }}" class="text-sm text-purple-600 hover:underline">Voir tout →</a>
            </div>

            @if($mouvementsRecents->isNotEmpty())
            <div class="space-y-3">
                @foreach($mouvementsRecents as $mv)
                <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
                        {{ $mv->type_mouvement === 'entree' ? 'bg-green-100' :
                           ($mv->type_mouvement === 'sortie' ? 'bg-red-100' : 'bg-blue-100') }}">
                        <i class="fas fa-{{ $mv->type_mouvement === 'entree' ? 'arrow-down' :
                                           ($mv->type_mouvement === 'sortie' ? 'arrow-up' : 'exchange-alt') }} text-sm
                            {{ $mv->type_mouvement === 'entree' ? 'text-green-600' :
                               ($mv->type_mouvement === 'sortie' ? 'text-red-600' : 'text-blue-600') }}">
                        </i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">
                            {{ $mv->type_mouvement_label }} — {{ $mv->product->name ?? '—' }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $mv->quantite_mouvement }} unité(s) · {{ $mv->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                <p class="text-sm">Aucun mouvement enregistré</p>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Produits en alerte — données du controller ──────── --}}
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">
                <i class="fas fa-exclamation-circle mr-2 text-red-600"></i>Produits en Alerte
            </h2>
            <a href="{{ route('gestionnaire.stock.alerts') }}" class="text-sm text-blue-600 hover:underline font-semibold">Voir tout →</a>
        </div>

        @if($produitsAlerte->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Stock Actuel</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Stock Min</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($produitsAlerte as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-center font-bold
                            {{ $product->stock_actuel <= 0 ? 'text-red-600' : 'text-yellow-600' }}">
                            {{ $product->stock_actuel }}
                        </td>
                        <td class="px-4 py-3 text-center text-sm text-gray-500">{{ $product->stock_minimum }}</td>
                        <td class="px-4 py-3">
                            @if($product->stock_actuel <= 0) <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Rupture</span>
                                @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Faible</span>
                                @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('gestionnaire.stock.create') }}" class="text-xs text-purple-600 hover:underline">Réapprovisionner</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <i class="fas fa-check-circle text-green-400 text-3xl mb-2 block"></i>
            <p class="text-sm font-medium">Aucun produit en alerte</p>
        </div>
        @endif
    </div>

    {{-- ── Résumé stock — calculs simples depuis $stats ─────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-check-circle mr-2 text-green-600"></i>Stock Normal
            </h3>
            {{-- ✅ Calcul simple — pas d'appel DB --}}
            <p class="text-4xl font-bold text-green-600">
                {{ max(0, $stats['total'] - $stats['faible'] - $stats['rupture']) }}
            </p>
            <p class="text-gray-500 text-sm mt-2">Produits en bon état</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-exclamation-triangle mr-2 text-yellow-600"></i>Stock Faible
            </h3>
            <p class="text-4xl font-bold text-yellow-600">{{ $stats['faible'] }}</p>
            <p class="text-gray-500 text-sm mt-2">À reconstituer</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-times-circle mr-2 text-red-600"></i>Rupture Stock
            </h3>
            <p class="text-4xl font-bold text-red-600">{{ $stats['rupture'] }}</p>
            <p class="text-gray-500 text-sm mt-2">Indisponible</p>
        </div>
    </div>

</div>
@endsection
