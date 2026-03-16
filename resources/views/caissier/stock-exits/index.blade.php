@extends('layouts.app')

@section('title', 'Historique des Sorties de Stock')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">
                <i class="fas fa-arrow-up mr-3 text-red-600"></i>Sorties de Stock
            </h1>
            <p class="text-gray-600 mt-2">Historique de tous les mouvements de sortie</p>
        </div>
        <a href="{{ route('caissier.stock.adjust') }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300 flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            Nouvelle Sortie
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('caissier.stock') }}" method="GET" class="flex gap-4 flex-wrap">
            <div class="flex-1 min-w-[250px]">
                <input type="text" name="search" placeholder="Rechercher par produit ou référence..." value="{{ request('search') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div class="flex-1 min-w-[200px]">
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Tous les types --</option>
                    <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>Vente</option>
                    <option value="damage" {{ request('type') == 'damage' ? 'selected' : '' }}>Endommagé</option>
                    <option value="loss" {{ request('type') == 'loss' ? 'selected' : '' }}>Perte/Casse</option>
                    <option value="return" {{ request('type') == 'return' ? 'selected' : '' }}>Retour</option>
                    <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>Autre</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-search mr-2"></i>Filtrer
            </button>
            @if(request('search') || request('type') || request('date_from'))
            <a href="{{ route('caissier.stock') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-times mr-2"></i>Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <p class="text-gray-500 text-sm">Total Sorties (Mois)</p>
            <p class="text-3xl font-bold text-red-600">0</p>
            <p class="text-xs text-gray-400 mt-2">Mouvements sortants</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <p class="text-gray-500 text-sm">Quantité Totale</p>
            <p class="text-3xl font-bold text-orange-600">0</p>
            <p class="text-xs text-gray-400 mt-2">Unités retirées</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <p class="text-gray-500 text-sm">Valeur Sortie</p>
            <p class="text-3xl font-bold text-yellow-600">0 FCFA</p>
            <p class="text-xs text-gray-400 mt-2">Coût estimé</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <p class="text-gray-500 text-sm">Dommages/Pertes</p>
            <p class="text-3xl font-bold text-purple-600">0</p>
            <p class="text-xs text-gray-400 mt-2">Articles non-vendus</p>
        </div>
    </div>

    <!-- Sorties Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Type</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Produit</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Quantité</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Référence</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Responsable</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exits ?? [] as $exit)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-900">{{ $exit->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($exit->exit_type === 'sale') bg-green-100 text-green-800
                                @elseif($exit->exit_type === 'damage') bg-red-100 text-red-800
                                @elseif($exit->exit_type === 'loss') bg-orange-100 text-orange-800
                                @elseif($exit->exit_type === 'return') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $exit->exit_type == 'damage' ? 'Endommagé' : ($exit->exit_type == 'loss' ? 'Perte' : ($exit->exit_type == 'return' ? 'Retour' : ucfirst($exit->exit_type))) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $exit->product->name ?? 'Produit supprimé' }}</p>
                                <p class="text-xs text-gray-500">{{ $exit->product->code_barre ?? '-' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-red-600">{{ $exit->quantity ?? 0 }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-700">{{ $exit->reference ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-700">{{ $exit->responsible ?? auth()->user()->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded transition" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="bg-gray-100 hover:bg-gray-200 text-gray-600 p-2 rounded transition" title="Imprimer">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-600 text-lg mb-4">Aucune sortie de stock enregistrée</p>
                                <a href="{{ route('caissier.stock.adjust') }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                                    <i class="fas fa-plus-circle mr-2"></i>Enregistrer une sortie
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($exits) && method_exists($exits, 'links'))
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $exits->links() }}
        </div>
        @endif
    </div>

    <!-- Export Options -->
    <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
        <h3 class="text-lg font-bold text-blue-800 mb-4">
            <i class="fas fa-download mr-2"></i>Exporter les Données
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition">
                <i class="fas fa-file-pdf mr-2"></i>Télécharger en PDF
            </button>
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition">
                <i class="fas fa-file-excel mr-2"></i>Télécharger en Excel
            </button>
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition">
                <i class="fas fa-file-csv mr-2"></i>Télécharger en CSV
            </button>
        </div>
    </div>

    <!-- Legend -->
    <div class="mt-8 bg-gray-50 rounded-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-key mr-2"></i>Légende des Types de Sortie
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Vente</span>
                <span class="text-sm text-gray-600">Vente au client</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Endommagé</span>
                <span class="text-sm text-gray-600">Produit endommagé</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-semibold rounded-full">Perte</span>
                <span class="text-sm text-gray-600">Perte/Casse</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">Retour</span>
                <span class="text-sm text-gray-600">Retour client</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">Autre</span>
                <span class="text-sm text-gray-600">Autre motif</span>
            </div>
        </div>
    </div>
</div>
@endsection
