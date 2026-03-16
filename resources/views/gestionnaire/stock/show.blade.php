@extends('layouts.gestionnaire')

@section('title', $product->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('gestionnaire.stock') }}" class="text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-box mr-3 text-purple-600"></i>{{ $product->name }}
            </h1>
            <p class="text-gray-500 mt-1">{{ $product->category->name ?? '—' }} · {{ $product->unite }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        {{-- ── Fiche produit ────────────────────────────────── --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-info-circle mr-2 text-purple-500"></i>Informations produit
            </h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Code barre</p>
                    <p class="font-mono font-medium">{{ $product->code_barre ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Unité</p>
                    <p class="font-medium">{{ $product->unite ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Prix d'achat</p>
                    <p class="font-medium">{{ number_format($product->prix_achat, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-gray-500">Prix de vente</p>
                    <p class="font-medium text-green-600">{{ number_format($product->prix_vente, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-gray-500">Stock minimum</p>
                    <p class="font-medium">{{ $product->stock_minimum }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Valeur du stock</p>
                    <p class="font-medium text-purple-600">
                        {{ number_format($product->stock_actuel * $product->prix_achat, 0, ',', ' ') }} FCFA
                    </p>
                </div>
            </div>

            @if($product->description)
            <div class="mt-4 pt-4 border-t">
                <p class="text-gray-500 text-sm">Description</p>
                <p class="text-gray-700 mt-1">{{ $product->description }}</p>
            </div>
            @endif
        </div>

        {{-- ── Stock actuel + Ajustement ────────────────────── --}}
        <div class="space-y-4">
            {{-- Statut stock --}}
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-sm text-gray-500 mb-2">Stock actuel</p>
                <p class="text-5xl font-bold mb-2
                    {{ $product->stock_actuel <= 0 ? 'text-red-600' :
                       ($product->stock_actuel <= $product->stock_minimum ? 'text-yellow-600' : 'text-green-600') }}">
                    {{ $product->stock_actuel }}
                </p>
                <p class="text-gray-400 text-sm">{{ $product->unite }}</p>

                @if($product->stock_actuel <= 0) <span class="mt-3 inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                    Rupture de stock
                    </span>
                    @elseif($product->stock_actuel <= $product->stock_minimum)
                        <span class="mt-3 inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                            Stock faible
                        </span>
                        @else
                        <span class="mt-3 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                            Normal
                        </span>
                        @endif

                        {{-- Barre de progression --}}
                        @php
                        $pct = $product->stock_minimum > 0
                        ? min(100, ($product->stock_actuel / ($product->stock_minimum * 2)) * 100)
                        : 100;
                        @endphp
                        <div class="mt-4 bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all
                        {{ $product->stock_actuel <= 0 ? 'bg-red-500' :
                           ($product->stock_actuel <= $product->stock_minimum ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ $pct }}%">
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Min : {{ $product->stock_minimum }}</p>
            </div>

            {{-- Formulaire ajustement --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-3">
                    <i class="fas fa-sliders-h mr-2 text-blue-500"></i>Ajuster le stock
                </h3>
                <form method="POST" action="{{ route('gestionnaire.stock.adjust', $product) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="text-xs text-gray-500 font-medium block mb-1">Nouveau stock *</label>
                        <input type="number" name="nouveau_stock" min="0" required value="{{ $product->stock_actuel }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                        @error('nouveau_stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="text-xs text-gray-500 font-medium block mb-1">Motif *</label>
                        <input type="text" name="motif" required placeholder="Ex: Inventaire physique..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                        @error('motif')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg text-sm transition">
                        Confirmer l'ajustement
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Alertes actives ─────────────────────────────────── --}}
    @if($alertes->count())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-red-800 mb-2">
            <i class="fas fa-bell mr-2"></i>Alertes actives
        </h3>
        @foreach($alertes as $alerte)
        <div class="flex items-center justify-between text-sm py-1">
            <span class="text-red-700">{{ $alerte->message }}</span>
            <form method="POST" action="{{ route('gestionnaire.stock.alert.resolve', $alerte) }}">
                @csrf @method('PATCH')
                <button class="text-xs text-red-500 hover:underline ml-4">Résoudre</button>
            </form>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Historique mouvements ────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="font-semibold text-gray-800">
                <i class="fas fa-history mr-2 text-purple-500"></i>Historique des mouvements
            </h2>
            <span class="text-sm text-gray-500">{{ $movements->total() }} mouvement(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Avant</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Mouvement</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Après</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Par</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($movements as $mv)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm text-gray-600">
                            {{ $mv->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $mv->type_mouvement_badge === 'success' ? 'bg-green-100 text-green-700' :
                                   ($mv->type_mouvement_badge === 'danger'  ? 'bg-red-100 text-red-700' :
                                                                               'bg-blue-100 text-blue-700') }}">
                                {{ $mv->type_mouvement_label }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center text-sm">{{ $mv->quantite_avant }}</td>
                        <td class="px-6 py-3 text-center font-bold text-sm
                            {{ $mv->type_mouvement === 'entree' ? 'text-green-600' :
                               ($mv->type_mouvement === 'sortie' ? 'text-red-600' : 'text-blue-600') }}">
                            {{ $mv->type_mouvement === 'entree' ? '+' : ($mv->type_mouvement === 'sortie' ? '-' : '±') }}{{ $mv->quantite_mouvement }}
                        </td>
                        <td class="px-6 py-3 text-center text-sm font-medium">{{ $mv->quantite_apres }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $mv->user->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $mv->motif ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2 block"></i>
                            Aucun mouvement enregistré
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $movements->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
