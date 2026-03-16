@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.stock') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-box mr-3 text-blue-600"></i>{{ $product->name }}
            </h1>
            <p class="text-gray-500 mt-1">{{ $product->category->name ?? '—' }} · {{ $product->unite }}</p>
        </div>
        {{-- Modifier seuil (Admin uniquement) --}}
        <button onclick="openThresholdModal()" class="flex items-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium px-4 py-2 rounded-lg transition text-sm">
            <i class="fas fa-pen"></i> Modifier seuil
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        {{-- ── Infos produit ────────────────────────────────── --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informations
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
                    <p class="text-gray-500">Seuil minimum</p>
                    <p class="font-medium flex items-center gap-2">
                        {{ $product->stock_minimum }}
                        <button onclick="openThresholdModal()" class="text-blue-500 hover:text-blue-700 text-xs">
                            <i class="fas fa-pen"></i>
                        </button>
                    </p>
                </div>
                <div>
                    <p class="text-gray-500">Valeur du stock</p>
                    <p class="font-medium text-blue-600">{{ number_format($product->stock_actuel * $product->prix_achat, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>
        </div>

        {{-- ── Stock + ajustement ───────────────────────────── --}}
        <div class="space-y-4">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-sm text-gray-500 mb-2">Stock actuel</p>
                <p class="text-5xl font-bold mb-2
                    {{ $product->stock_actuel <= 0 ? 'text-red-600' :
                       ($product->stock_actuel <= $product->stock_minimum ? 'text-yellow-600' : 'text-green-600') }}">
                    {{ $product->stock_actuel }}
                </p>
                <p class="text-gray-400 text-sm">{{ $product->unite }}</p>
                @if($product->stock_actuel <= 0) <span class="mt-3 inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Rupture</span>
                    @elseif($product->stock_actuel <= $product->stock_minimum)
                        <span class="mt-3 inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Stock faible</span>
                        @else
                        <span class="mt-3 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Normal</span>
                        @endif
                        @php
                        $pct = $product->stock_minimum > 0
                        ? min(100, ($product->stock_actuel / ($product->stock_minimum * 2)) * 100) : 100;
                        @endphp
                        <div class="mt-4 bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $product->stock_actuel <= 0 ? 'bg-red-500' : ($product->stock_actuel <= $product->stock_minimum ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Seuil : {{ $product->stock_minimum }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-3">
                    <i class="fas fa-sliders-h mr-2 text-orange-500"></i>Ajuster le stock
                </h3>
                <form method="POST" action="{{ route('admin.stock.adjust', $product) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="text-xs text-gray-500 font-medium block mb-1">Nouveau stock *</label>
                        <input type="number" name="nouveau_stock" min="0" required value="{{ $product->stock_actuel }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
                    </div>
                    <div class="mb-4">
                        <label class="text-xs text-gray-500 font-medium block mb-1">Motif *</label>
                        <input type="text" name="motif" required placeholder="Ex: Inventaire..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
                    </div>
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 rounded-lg text-sm transition">
                        Confirmer l'ajustement
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Alertes actives ─────────────────────────────────── --}}
    @if($alertes->count())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-red-800 mb-2"><i class="fas fa-bell mr-2"></i>Alertes actives</h3>
        @foreach($alertes as $alerte)
        <div class="flex items-center justify-between text-sm py-1">
            <span class="text-red-700">{{ $alerte->message }}</span>
            <form method="POST" action="{{ route('admin.stock.alert.resolve', $alerte) }}">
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
                <i class="fas fa-history mr-2 text-blue-500"></i>Historique des mouvements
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
                        <th class="px-6 py-3 w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($movements as $mv)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $mv->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $mv->type_mouvement === 'entree' ? 'bg-green-100 text-green-700' :
                                   ($mv->type_mouvement === 'sortie' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                                {{ $mv->type_mouvement_label }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center text-sm">{{ $mv->quantite_avant }}</td>
                        <td class="px-6 py-3 text-center font-bold text-sm
                            {{ $mv->type_mouvement === 'entree' ? 'text-green-600' : ($mv->type_mouvement === 'sortie' ? 'text-red-600' : 'text-blue-600') }}">
                            {{ $mv->type_mouvement === 'entree' ? '+' : ($mv->type_mouvement === 'sortie' ? '-' : '±') }}{{ $mv->quantite_mouvement }}
                        </td>
                        <td class="px-6 py-3 text-center text-sm font-medium">{{ $mv->quantite_apres }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $mv->user->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $mv->motif ?? '—' }}</td>
                        <td class="px-6 py-3 text-center">
                            {{-- Suppression Admin uniquement --}}
                            <form method="POST" action="{{ route('admin.stock.movement.destroy', $mv) }}" onsubmit="return confirm('Supprimer ce mouvement et annuler son effet sur le stock ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600" title="Supprimer">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2 block"></i>Aucun mouvement
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
        <div class="px-6 py-4 border-t">{{ $movements->links() }}</div>
        @endif
    </div>
</div>

{{-- Modal seuil minimum --}}
<div id="thresholdModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">
                <i class="fas fa-pen mr-2 text-blue-500"></i>Modifier le seuil minimum
            </h3>
            <button onclick="document.getElementById('thresholdModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.stock.threshold', $product) }}">
            @csrf @method('PATCH')
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau seuil *</label>
                <input type="number" name="stock_minimum" min="0" required value="{{ $product->stock_minimum }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('thresholdModal').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 font-medium py-2 rounded-lg">Annuler</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openThresholdModal() {
        document.getElementById('thresholdModal').classList.remove('hidden');
    }

</script>
@endsection
