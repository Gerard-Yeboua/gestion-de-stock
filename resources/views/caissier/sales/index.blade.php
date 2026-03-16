@extends('layouts.caissier')

@section('title', 'Mes Ventes')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-receipt mr-3 text-green-600"></i>Historique des Ventes
            </h1>
            <p class="text-gray-500 mt-1">Toutes vos transactions</p>
        </div>
        <a href="{{ route('caissier.sales.create') }}" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Nouvelle Vente
        </a>
    </div>

    {{-- ── Stats rapides ────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Ventes Aujourd'hui</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">
                {{ number_format($sales->where('created_at', '>=', today())->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
            <p class="text-xs text-gray-400 mt-1">
                {{ $sales->where('created_at', '>=', today())->count() }} transaction(s)
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total ce mois</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">
                {{ number_format($sales->where('created_at', '>=', now()->startOfMonth())->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-purple-500">
            <p class="text-sm text-gray-500">Total ventes</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $sales->total() }}</p>
            <p class="text-xs text-gray-400 mt-1">Toutes transactions</p>
        </div>
    </div>

    {{-- ── Tableau ventes ───────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">{{ $sales->total() }} vente(s)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Facture</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Articles</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-mono text-gray-600">
                            #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">
                                {{ $sale->customer_name ?? 'Client anonyme' }}
                            </p>
                            @if($sale->customer_phone)
                            <p class="text-xs text-gray-400">{{ $sale->customer_phone }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                {{ $sale->items_count }} article(s)
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-green-600">
                            {{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $sale->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('caissier.sales.show', $sale) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                <i class="fas fa-eye mr-1"></i>Détails
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-receipt text-4xl mb-3 block"></i>
                            <p class="font-medium">Aucune vente enregistrée</p>
                            <a href="{{ route('caissier.sales.create') }}" class="inline-block mt-3 text-green-600 hover:underline text-sm">
                                Créer une première vente →
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="px-6 py-4 border-t">{{ $sales->links() }}</div>
        @endif
    </div>
</div>
@endsection
