@extends('layouts.caissier')

@section('title', 'Vente #' . str_pad($sale->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('caissier.sales.index') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-receipt mr-3 text-green-600"></i>
                Vente #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
            <p class="text-gray-500 mt-1">{{ $sale->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        {{-- Bouton imprimer --}}
        <button onclick="window.print()" class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-lg transition">
            <i class="fas fa-print"></i> Imprimer
        </button>
    </div>

    {{-- ── Ticket de caisse ─────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6" id="ticket">

        {{-- En-tête ticket --}}
        <div class="bg-green-600 px-6 py-4 text-white text-center">
            <h2 class="text-xl font-bold">TICKET DE CAISSE</h2>
            <p class="text-green-100 text-sm mt-1">
                Vente #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                · {{ $sale->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <div class="p-6">

            {{-- Infos client + caissier --}}
            <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b">
                <div>
                    <p class="text-xs text-gray-500 font-medium uppercase mb-1">Client</p>
                    <p class="font-semibold text-gray-900">
                        {{ $sale->customer_name ?? 'Client anonyme' }}
                    </p>
                    @if($sale->customer_phone)
                    <p class="text-sm text-gray-500">{{ $sale->customer_phone }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500 font-medium uppercase mb-1">Caissier</p>
                    <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-gray-500">{{ $sale->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            {{-- Tableau des articles --}}
            <table class="min-w-full mb-6">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase pb-3">Produit</th>
                        <th class="text-center text-xs font-semibold text-gray-500 uppercase pb-3">Qté</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase pb-3">Prix unit.</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase pb-3">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($sale->items as $item)
                    <tr class="py-3">
                        <td class="py-3">
                            <p class="font-medium text-gray-900">{{ $item->product->name ?? 'Produit supprimé' }}</p>
                            @if($item->product?->code_barre)
                            <p class="text-xs text-gray-400 font-mono">{{ $item->product->code_barre }}</p>
                            @endif
                        </td>
                        <td class="py-3 text-center text-gray-700">{{ $item->quantity }}</td>
                        <td class="py-3 text-right text-gray-700">
                            {{ number_format($item->unit_price, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="py-3 text-right font-semibold text-gray-900">
                            {{ number_format($item->total, 0, ',', ' ') }} FCFA
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Totaux --}}
            <div class="border-t-2 border-gray-200 pt-4 space-y-2">
                @php
                $subtotal = $sale->items->sum('total');
                $tva = $subtotal * 0.18;
                $total = $sale->total_amount;
                @endphp
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Sous-total</span>
                    <span class="font-medium">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>TVA (18%)</span>
                    <span class="font-medium">{{ number_format($tva, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between text-xl font-bold text-green-600 border-t pt-3 mt-3">
                    <span>TOTAL</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>

            {{-- Message de remerciement --}}
            <div class="text-center mt-6 pt-4 border-t border-dashed text-gray-400 text-sm">
                <p>Merci pour votre achat !</p>
                <p class="text-xs mt-1">Conservez ce ticket pour tout échange.</p>
            </div>
        </div>
    </div>

    {{-- ── Actions ──────────────────────────────────────────── --}}
    <div class="flex gap-3 justify-end mb-8">
        <a href="{{ route('caissier.sales.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus mr-2"></i>Nouvelle vente
        </a>
        <a href="{{ route('caissier.sales.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-list mr-2"></i>Retour à l'historique
        </a>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #ticket,
        #ticket * {
            visibility: visible;
        }

        #ticket {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
        }

        .bg-green-600 {
            background-color: #16a34a !important;
            -webkit-print-color-adjust: exact;
        }
    }

</style>
@endsection
