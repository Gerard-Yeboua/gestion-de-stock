@extends('layouts.gestionnaire')

@section('title', 'Gestion du Stock')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-warehouse mr-3 text-purple-600"></i>Gestion du Stock
            </h1>
            <p class="text-gray-600 mt-1">Suivi en temps réel de vos produits</p>
        </div>
        <a href="{{ route('gestionnaire.stock.create') }}" class="flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Nouvelle entrée
        </a>
    </div>

    {{-- ── Cartes statistiques ──────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Produits</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-boxes text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Stock Faible</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['faible'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-exclamation-triangle text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Rupture Stock</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['rupture'] }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-times-circle text-2xl text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Valeur Stock</p>
                    <p class="text-xl font-bold text-gray-900 mt-1">
                        {{ number_format($stats['valeur'], 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-coins text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Alertes actives ─────────────────────────────────── --}}
    @if($alertes->count())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-red-800">
                <i class="fas fa-bell mr-2"></i>{{ $alertes->count() }} alerte(s) active(s)
            </h3>
            <a href="{{ route('gestionnaire.stock.alerts') }}" class="text-sm text-red-600 hover:underline font-medium">
                Voir tout →
            </a>
        </div>
        <div class="space-y-1">
            @foreach($alertes as $alerte)
            <div class="flex items-center justify-between text-sm">
                <span class="text-red-700">
                    <i class="fas fa-circle text-xs mr-1
                        {{ $alerte->type_alerte === 'rupture' ? 'text-red-500' : 'text-yellow-500' }}"></i>
                    {{ $alerte->product->name ?? '—' }} — {{ $alerte->type_alerte_label }}
                </span>
                <form method="POST" action="{{ route('gestionnaire.stock.alert.resolve', $alerte) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs text-red-500 hover:text-red-700 underline">Résoudre</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Filtres ──────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('gestionnaire.stock') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="text-xs text-gray-500 font-medium block mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou code barre..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>

            <div class="min-w-40">
                <label class="text-xs text-gray-500 font-medium block mb-1">Catégorie</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                    <option value="">Toutes</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-36">
                <label class="text-xs text-gray-500 font-medium block mb-1">Statut</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                    <option value="">Tous</option>
                    <option value="normal" {{ request('status') === 'normal'  ? 'selected' : '' }}>Normal</option>
                    <option value="faible" {{ request('status') === 'faible'  ? 'selected' : '' }}>Stock faible</option>
                    <option value="rupture" {{ request('status') === 'rupture' ? 'selected' : '' }}>Rupture</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-search mr-1"></i>Filtrer
                </button>
                <a href="{{ route('gestionnaire.stock') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- ── Tableau produits ─────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">
                {{ $products->total() }} produit(s) trouvé(s)
            </h2>
            <a href="{{ route('gestionnaire.stock.history') }}" class="text-sm text-purple-600 hover:underline">
                <i class="fas fa-history mr-1"></i>Voir l'historique
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code Barre</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Actuel</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Min</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->unite }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">
                            {{ $product->code_barre ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-lg font-bold
                                {{ $product->stock_actuel <= 0 ? 'text-red-600' :
                                   ($product->stock_actuel <= $product->stock_minimum ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $product->stock_actuel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">
                            {{ $product->stock_minimum }}
                        </td>
                        <td class="px-6 py-4">
                            @if($product->stock_actuel <= 0) <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                Rupture
                                </span>
                                @elseif($product->stock_actuel <= $product->stock_minimum)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                        Stock faible
                                    </span>
                                    @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                        Normal
                                    </span>
                                    @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('gestionnaire.stock.show', $product) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium" title="Voir détail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openAdjustModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock_actuel }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium" title="Ajuster stock">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Aucun produit trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>

{{-- ── Modal Ajustement ─────────────────────────────────────── --}}
<div id="adjustModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">
                <i class="fas fa-sliders-h mr-2 text-blue-600"></i>Ajuster le stock
            </h3>
            <button onclick="closeAdjustModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <p class="text-sm text-gray-600 mb-4">Produit : <strong id="modalProductName"></strong></p>
        <p class="text-sm text-gray-500 mb-4">
            Stock actuel : <strong id="modalCurrentStock" class="text-blue-600"></strong>
        </p>

        <form id="adjustForm" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau stock *</label>
                <input type="number" name="nouveau_stock" id="modalNewStock" min="0" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Motif de l'ajustement *</label>
                <input type="text" name="motif" required placeholder="Ex: Inventaire physique, perte..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeAdjustModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-lg transition">
                    Annuler
                </button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition">
                    Confirmer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAdjustModal(id, name, currentStock) {
        document.getElementById('modalProductName').textContent = name;
        document.getElementById('modalCurrentStock').textContent = currentStock;
        document.getElementById('modalNewStock').value = currentStock;
        document.getElementById('adjustForm').action = `/gestionnaire/stock/${id}/adjust`;
        document.getElementById('adjustModal').classList.remove('hidden');
    }

    function closeAdjustModal() {
        document.getElementById('adjustModal').classList.add('hidden');
    }
    // Fermer en cliquant en dehors
    document.getElementById('adjustModal').addEventListener('click', function(e) {
        if (e.target === this) closeAdjustModal();
    });

</script>
@endsection
