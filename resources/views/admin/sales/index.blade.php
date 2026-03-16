@extends('layouts.app')

@section('title', 'Ventes')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-cash-register mr-3 text-green-600"></i>Toutes les Ventes
            </h1>
            <p class="text-gray-500 mt-1">Historique complet des transactions</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N°</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Caissier</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Articles</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sales ?? [] as $sale)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-mono">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 text-sm">{{ $sale->customer_name ?? 'Anonyme' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $sale->cashier->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-center text-sm">{{ $sale->items_count }}</td>
                        <td class="px-6 py-4 text-right font-bold text-green-600">
                            {{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-receipt text-4xl mb-3 block"></i>
                            Aucune vente enregistrée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($sales) && $sales->hasPages())
        <div class="px-6 py-4 border-t">{{ $sales->links() }}</div>
        @endif
    </div>
</div>
@endsection
