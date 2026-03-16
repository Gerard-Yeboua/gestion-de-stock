@extends('layouts.app')

@section('title', 'Achats')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-shopping-cart mr-3 text-blue-600"></i>Gestion des Achats
            </h1>
            <p class="text-gray-500 mt-1">Bons d'entrée de stock</p>
        </div>
        <a href="{{ route('gestionnaire.stock.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Nouvelle Entrée Stock
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Bon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Responsable</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($entries ?? \App\Models\StockEntry::with('user')->latest()->paginate(20) as $entry)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-mono font-medium">{{ $entry->numero_bon }}</td>
                        <td class="px-6 py-4 text-sm">{{ $entry->user->name ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $entry->statut === 'validé' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($entry->statut ?? 'en cours') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold">
                            {{ number_format($entry->montant_total, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $entry->date_entree ? \Carbon\Carbon::parse($entry->date_entree)->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('gestionnaire.stock.history') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-shopping-cart text-4xl mb-3 block"></i>
                            Aucun achat enregistré
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
