@extends('layouts.caissier')

@section('title', 'Dashboard Caissier')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-cash-register mr-3 text-green-600"></i>Dashboard Caissier
        </h1>
        <p class="text-gray-600 mt-2">
            Bonjour <strong>{{ auth()->user()->name }}</strong> —
            {{ now()->translatedFormat('l d F Y') }}
        </p>
    </div>

    {{-- ── Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ventes Aujourd'hui</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">
                        {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA
                    </p>
                    <p class="text-sm text-gray-500 mt-1">{{ $transactionsAujourdhui }} transaction(s)</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-money-bill-wave text-3xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Transactions</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $transactionsAujourdhui }}</p>
                    <p class="text-sm text-gray-500 mt-1">Aujourd'hui</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-receipt text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ticket Moyen</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">
                        {{ number_format($ticketMoyen, 0, ',', ' ') }} FCFA
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Par transaction</p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-chart-line text-3xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Produits</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $produitsDisponibles }}</p>
                    <p class="text-sm text-gray-500 mt-1">Disponibles en stock</p>
                </div>
                <div class="bg-orange-100 rounded-full p-4">
                    <i class="fas fa-boxes text-3xl text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Actions rapides + Dernières ventes ─────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Actions rapides --}}
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-bolt mr-2 text-yellow-600"></i>Actions Rapides
            </h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('caissier.sales.create') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-plus-circle text-3xl text-green-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Nouvelle Vente</span>
                </a>
                <a href="{{ route('caissier.sales.index') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-list text-3xl text-blue-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Historique Ventes</span>
                </a>
                <a href="{{ route('caissier.catalog') }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition">
                    <i class="fas fa-cube text-3xl text-orange-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Catalogue</span>
                </a>
                <a href="{{ route('caissier.reports') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                    <i class="fas fa-chart-bar text-3xl text-purple-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700 text-center">Rapports</span>
                </a>
            </div>
        </div>

        {{-- Dernières ventes réelles --}}
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-history mr-2 text-blue-600"></i>Dernières Ventes
                </h2>
                <a href="{{ route('caissier.sales.index') }}" class="text-sm text-green-600 hover:underline">Voir tout →</a>
            </div>

            @if($dernieresVentes->count())
            <div class="space-y-3">
                @foreach($dernieresVentes as $vente)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                Vente #{{ str_pad($vente->id, 5, '0', STR_PAD_LEFT) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $vente->customer_name ?? 'Client anonyme' }}
                                · {{ $vente->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-green-600">
                            {{ number_format($vente->total_amount, 0, ',', ' ') }} FCFA
                        </p>
                        <a href="{{ route('caissier.sales.show', $vente) }}" class="text-xs text-blue-500 hover:underline">Détails</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-receipt text-3xl mb-2 block opacity-40"></i>
                <p class="text-sm">Aucune vente pour le moment</p>
                <a href="{{ route('caissier.sales.create') }}" class="inline-block mt-3 text-green-600 hover:underline text-sm">
                    Créer une première vente →
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Résumé ventes ────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-calendar-day mr-2 text-blue-600"></i>Aujourd'hui
            </h3>
            <p class="text-4xl font-bold text-blue-600">
                {{ number_format($ventesAujourdhui, 0, ',', ' ') }} FCFA
            </p>
            <p class="text-gray-500 text-sm mt-2">{{ $transactionsAujourdhui }} transaction(s)</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-calendar-week mr-2 text-purple-600"></i>Cette Semaine
            </h3>
            <p class="text-4xl font-bold text-purple-600">
                {{ number_format($ventesSemaine, 0, ',', ' ') }} FCFA
            </p>
            <p class="text-gray-500 text-sm mt-2">{{ $transactionsSemaine }} transaction(s)</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-calendar-alt mr-2 text-green-600"></i>Ce Mois
            </h3>
            <p class="text-4xl font-bold text-green-600">
                {{ number_format($ventesMois, 0, ',', ' ') }} FCFA
            </p>
            <p class="text-gray-500 text-sm mt-2">{{ $transactionsMois }} transaction(s)</p>
        </div>
    </div>
</div>
@endsection
