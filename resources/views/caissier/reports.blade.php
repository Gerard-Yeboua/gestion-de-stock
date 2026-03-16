@extends('layouts.caissier')

@section('title', 'Mes Rapports')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-chart-bar mr-3 text-purple-600"></i>Mes Rapports
        </h1>
        <p class="text-gray-500 mt-1">Résumé de vos performances de vente</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Ventes Aujourd'hui</p>
            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ number_format(\App\Models\Sale::where('cashier_id', auth()->id())->whereDate('created_at', today())->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
            <p class="text-xs text-gray-400 mt-1">
                {{ \App\Models\Sale::where('cashier_id', auth()->id())->whereDate('created_at', today())->count() }} transaction(s)
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Cette Semaine</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ number_format(\App\Models\Sale::where('cashier_id', auth()->id())->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <p class="text-sm text-gray-500">Ce Mois</p>
            <p class="text-3xl font-bold text-purple-600 mt-2">
                {{ number_format(\App\Models\Sale::where('cashier_id', auth()->id())->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount'), 0, ',', ' ') }} FCFA
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-8 text-center text-gray-400">
        <i class="fas fa-chart-line text-5xl mb-4 block"></i>
        <p class="font-medium">Rapports détaillés disponibles prochainement</p>
        <a href="{{ route('caissier.sales.index') }}" class="inline-block mt-4 text-green-600 hover:underline text-sm">
            Voir l'historique des ventes →
        </a>
    </div>

</div>
@endsection
