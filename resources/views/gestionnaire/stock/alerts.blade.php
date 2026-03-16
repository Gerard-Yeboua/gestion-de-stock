@extends('layouts.gestionnaire')

@section('title', 'Alertes Stock')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('gestionnaire.stock') }}" class="text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-bell mr-3 text-red-600"></i>Alertes Stock
            </h1>
            <p class="text-gray-500 mt-1">Produits nécessitant une attention immédiate</p>
        </div>
    </div>

    {{-- ── Résumé rapide ────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
            <p class="text-3xl font-bold text-red-600">{{ $enRupture->count() }}</p>
            <p class="text-sm text-red-700 font-medium mt-1">Ruptures de stock</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
            <p class="text-3xl font-bold text-yellow-600">{{ $stockFaible->count() }}</p>
            <p class="text-sm text-yellow-700 font-medium mt-1">Stock faible</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center">
            <p class="text-3xl font-bold text-purple-600">{{ $alertes->count() }}</p>
            <p class="text-sm text-purple-700 font-medium mt-1">Alertes non résolues</p>
        </div>
    </div>

    {{-- ── Section ruptures ─────────────────────────────────── --}}
    @if($enRupture->count())
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="bg-red-600 px-6 py-3 flex items-center gap-2">
            <i class="fas fa-times-circle text-white"></i>
            <h2 class="font-semibold text-white">
                Ruptures de Stock ({{ $enRupture->count() }})
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Actuel</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Min</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($enRupture as $product)
                    <tr class="hover:bg-red-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->unite }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xl font-bold text-red-600">{{ $product->stock_actuel }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">
                            {{ $product->stock_minimum }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('gestionnaire.stock.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    <i class="fas fa-plus mr-1"></i>Réapprovisionner
                                </a>
                                <a href="{{ route('gestionnaire.stock.show', $product) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    <i class="fas fa-eye mr-1"></i>Détail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ── Section stock faible ─────────────────────────────── --}}
    @if($stockFaible->count())
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="bg-yellow-500 px-6 py-3 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-white"></i>
            <h2 class="font-semibold text-white">
                Stock Faible ({{ $stockFaible->count() }})
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Actuel</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Min</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($stockFaible as $product)
                    @php
                    $pct = $product->stock_minimum > 0
                    ? round(($product->stock_actuel / $product->stock_minimum) * 100)
                    : 100;
                    @endphp
                    <tr class="hover:bg-yellow-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->unite }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xl font-bold text-yellow-600">{{ $product->stock_actuel }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">
                            {{ $product->stock_minimum }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-8">{{ $pct }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('gestionnaire.stock.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    <i class="fas fa-plus mr-1"></i>Réapprovisionner
                                </a>
                                <a href="{{ route('gestionnaire.stock.show', $product) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    <i class="fas fa-eye mr-1"></i>Détail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ── Alertes système non résolues ────────────────────── --}}
    @if($alertes->count())
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="font-semibold text-gray-800">
                <i class="fas fa-bell mr-2 text-purple-500"></i>Alertes système non résolues
            </h2>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach($alertes as $alerte)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full
                        {{ $alerte->severity === 'danger'  ? 'bg-red-500' :
                           ($alerte->severity === 'warning' ? 'bg-yellow-500' : 'bg-blue-500') }}">
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-900">
                            {{ $alerte->product->name ?? 'Produit inconnu' }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $alerte->message }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $alerte->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ $alerte->severity === 'danger'  ? 'bg-red-100 text-red-700' :
                           ($alerte->severity === 'warning' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                        {{ $alerte->type_alerte_label }}
                    </span>
                    <form method="POST" action="{{ route('gestionnaire.stock.alert.resolve', $alerte) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-sm text-gray-500 hover:text-green-600 font-medium transition" title="Marquer comme résolue">
                            <i class="fas fa-check-circle mr-1"></i>Résoudre
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Aucune alerte ────────────────────────────────────── --}}
    @if($enRupture->isEmpty() && $stockFaible->isEmpty() && $alertes->isEmpty())
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-check-circle text-green-500 text-6xl mb-4 block"></i>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Tout est en ordre !</h2>
        <p class="text-gray-500">Aucune alerte de stock active en ce moment.</p>
        <a href="{{ route('gestionnaire.stock') }}" class="inline-block mt-4 bg-purple-600 hover:bg-purple-700 text-white font-medium px-5 py-2 rounded-lg transition">
            Retour au stock
        </a>
    </div>
    @endif

</div>
@endsection
