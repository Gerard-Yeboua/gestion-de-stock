@extends('layouts.app')

@section('title', 'Gestion du Stock')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-warehouse mr-3 text-blue-600"></i>Gestion du Stock
            </h1>
            <p class="text-gray-500 mt-1">Vue complète — tous les produits</p>
        </div>
        <div class="flex gap-3">
            {{-- Résoudre toutes les alertes --}}
            @if($stats['alertes'] > 0)
            <form method="POST" action="{{ route('admin.stock.alerts.resolve-all') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 bg-red-100 hover:bg-red-200 text-red-700 font-medium px-4 py-2.5 rounded-lg transition" onclick="return confirm('Résoudre toutes les alertes ?')">
                    <i class="fas fa-check-double"></i>
                    Résoudre tout ({{ $stats['alertes'] }})
                </button>
            </form>
            @endif
            <a href="{{ route('admin.stock.alerts') }}" class="flex items-center gap-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-medium px-4 py-2.5 rounded-lg transition">
                <i class="fas fa-bell"></i> Alertes
            </a>
            <a href="{{ route('admin.stock.history') }}" class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2.5 rounded-lg transition">
                <i class="fas fa-history"></i> Historique
            </a>
        </div>
    </div>

    {{-- ── Stats ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total Produits</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500">Stock Faible</p>
            <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['faible'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-red-500">
            <p class="text-sm text-gray-500">Ruptures</p>
            <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['rupture'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Valeur Stock</p>
            <p class="text-lg font-bold text-green-600 mt-1">
                {{ number_format($stats['valeur'], 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-teal-500">
            <p class="text-sm text-gray-500">Entrées Aujourd'hui</p>
            <p class="text-3xl font-bold text-teal-600 mt-1">+{{ $stats['entrees_jour'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-orange-500">
            <p class="text-sm text-gray-500">Sorties Aujourd'hui</p>
            <p class="text-3xl font-bold text-orange-600 mt-1">-{{ $stats['sorties_jour'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-purple-500 col-span-2">
            <p class="text-sm text-gray-500">Alertes Non Résolues</p>
            <div class="flex items-center gap-3 mt-1">
                <p class="text-3xl font-bold text-purple-600">{{ $stats['alertes'] }}</p>
                @if($stats['alertes'] > 0)
                <a href="{{ route('admin.stock.alerts') }}" class="text-sm text-purple-600 hover:underline font-medium">
                    Voir les alertes →
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Alertes actives (5 dernières) ───────────────────── --}}
    @if($alertes->count())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-red-800">
                <i class="fas fa-bell mr-2"></i>{{ $alertes->count() }} alerte(s) récente(s)
            </h3>
            <a href="{{ route('admin.stock.alerts') }}" class="text-sm text-red-600 hover:underline">
                Gérer toutes →
            </a>
        </div>
        <div class="space-y-1">
            @foreach($alertes as $alerte)
            <div class="flex items-center justify-between text-sm py-1">
                <span class="text-red-700">
                    <i class="fas fa-circle text-xs mr-1
                        {{ $alerte->severity === 'danger' ? 'text-red-500' : 'text-yellow-500' }}"></i>
                    {{ $alerte->product->name ?? '—' }} — {{ $alerte->type_alerte_label }}
                </span>
                <form method="POST" action="{{ route('admin.stock.alert.resolve', $alerte) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs text-red-500 hover:underline">Résoudre</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Filtres ──────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('admin.stock') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="text-xs text-gray-500 font-medium block mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou code barre..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="min-w-40">
                <label class="text-xs text-gray-500 font-medium block mb-1">Catégorie</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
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
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="normal" {{ request('status') === 'normal'  ? 'selected' : '' }}>Normal</option>
                    <option value="faible" {{ request('status') === 'faible'  ? 'selected' : '' }}>Stock faible</option>
                    <option value="rupture" {{ request('status') === 'rupture' ? 'selected' : '' }}>Rupture</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-search mr-1"></i>Filtrer
                </button>
                <a href="{{ route('admin.stock') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- ── Tableau produits ─────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="font-semibold text-gray-800">{{ $products->total() }} produit(s)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Seuil Min</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valeur</th>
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
                                    <p class="text-xs text-gray-400 font-mono">{{ $product->code_barre ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-lg font-bold
                                {{ $product->stock_actuel <= 0 ? 'text-red-600' :
                                   ($product->stock_actuel <= $product->stock_minimum ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $product->stock_actuel }}
                            </span>
                            <span class="text-xs text-gray-400 block">{{ $product->unite }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{-- Seuil éditable inline (Admin uniquement) --}}
                            <button onclick="openThresholdModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock_minimum }})" class="text-sm text-blue-600 hover:text-blue-800 font-mono font-medium hover:underline" title="Modifier le seuil">
                                {{ $product->stock_minimum }}
                                <i class="fas fa-pen text-xs ml-1"></i>
                            </button>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->stock_actuel <= 0) <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Rupture</span>
                                @elseif($product->stock_actuel <= $product->stock_minimum)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Stock faible</span>
                                    @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Normal</span>
                                    @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-gray-700">
                            {{ number_format($product->stock_actuel * $product->prix_achat, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.stock.show', $product) }}" class="text-blue-600 hover:text-blue-800" title="Voir détail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openAdjustModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock_actuel }})" class="text-orange-500 hover:text-orange-700" title="Ajuster stock">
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
        @if($products->hasPages())
        <div class="px-6 py-4 border-t">{{ $products->links() }}</div>
        @endif
    </div>
</div>

{{-- ── Modal Ajustement ─────────────────────────────────────── --}}
<div id="adjustModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">
                <i class="fas fa-sliders-h mr-2 text-orange-500"></i>Ajuster le stock
            </h3>
            <button onclick="closeModal('adjustModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <p class="text-sm text-gray-600 mb-1">Produit : <strong id="adjustName"></strong></p>
        <p class="text-sm text-gray-500 mb-4">Stock actuel : <strong id="adjustCurrent" class="text-blue-600"></strong></p>
        <form id="adjustForm" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau stock *</label>
                <input type="number" name="nouveau_stock" id="adjustNewStock" min="0" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Motif *</label>
                <input type="text" name="motif" required placeholder="Ex: Inventaire physique, correction..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('adjustModal')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-lg">Annuler</button>
                <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 rounded-lg">Confirmer</button>
            </div>
        </form>
    </div>
</div>

{{-- ── Modal Seuil minimum (Admin uniquement) ──────────────── --}}
<div id="thresholdModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">
                <i class="fas fa-pen mr-2 text-blue-500"></i>Modifier le seuil minimum
            </h3>
            <button onclick="closeModal('thresholdModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <p class="text-sm text-gray-600 mb-4">Produit : <strong id="thresholdName"></strong></p>
        <form id="thresholdForm" method="POST">
            @csrf @method('PATCH')
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau seuil minimum *</label>
                <input type="number" name="stock_minimum" id="thresholdValue" min="0" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-400 mt-1">
                    Une alerte sera déclenchée quand le stock atteindra ce seuil.
                </p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('thresholdModal')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-lg">Annuler</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAdjustModal(id, name, stock) {
        document.getElementById('adjustName').textContent = name;
        document.getElementById('adjustCurrent').textContent = stock;
        document.getElementById('adjustNewStock').value = stock;
        document.getElementById('adjustForm').action = `/admin/stock/${id}/adjust`;
        document.getElementById('adjustModal').classList.remove('hidden');
    }

    function openThresholdModal(id, name, seuil) {
        document.getElementById('thresholdName').textContent = name;
        document.getElementById('thresholdValue').value = seuil;
        document.getElementById('thresholdForm').action = `/admin/stock/${id}/threshold`;
        document.getElementById('thresholdModal').classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    ['adjustModal', 'thresholdModal'].forEach(id => {
        document.getElementById(id).addEventListener('click', function(e) {
            if (e.target === this) closeModal(id);
        });
    });

</script>
@endsection
