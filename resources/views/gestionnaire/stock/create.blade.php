@extends('layouts.gestionnaire')

@section('title', 'Nouvelle Entrée de Stock')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('gestionnaire.stock') }}" class="text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-arrow-down mr-3 text-green-600"></i>Nouvelle Entrée de Stock
            </h1>
            <p class="text-gray-500 mt-1">Bon n° <strong class="text-purple-600">{{ $numero }}</strong></p>
        </div>
    </div>

    <form method="POST" action="{{ route('gestionnaire.stock.store') }}">
        @csrf

        {{-- ── Informations générales ───────────────────────── --}}
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-info-circle mr-2 text-purple-500"></i>Informations
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Fournisseur --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Fournisseur *
                    </label>
                    <select name="supplier_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2
                               focus:ring-purple-500 @error('supplier_id') border-red-500 @enderror">
                        <option value="">-- Sélectionnez un fournisseur --</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}{{ $supplier->telephone ? ' — ' . $supplier->telephone : '' }}
                        </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Date d'entrée --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Date d'entrée *
                    </label>
                    <input type="date" name="date_entree" value="{{ old('date_entree', today()->format('Y-m-d')) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 @error('date_entree') border-red-500 @enderror">
                    @error('date_entree')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Notes --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Remarques éventuelles..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
        </div>

        {{-- ── Lignes produits ──────────────────────────────── --}}
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-list mr-2 text-purple-500"></i>Produits
                </h2>
                <button type="button" onclick="ajouterLigne()" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </button>
            </div>

            {{-- Erreur globale lignes --}}
            @error('lignes')
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4 text-sm">
                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
            </div>
            @enderror

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50 rounded-lg">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit *</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-28">Qté *</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-36">Prix unitaire *</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-36">Date expiration</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase w-32">Sous-total</th>
                            <th class="px-4 py-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="lignes-container" class="divide-y divide-gray-100">
                        {{-- Ligne initiale --}}
                        <tr class="ligne-produit" id="ligne-0">
                            <td class="px-4 py-3">
                                <select name="lignes[0][product_id]" required onchange="majPrix(this, 0)" class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                                    <option value="">-- Sélectionnez --</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-prix="{{ $product->prix_achat }}" data-stock="{{ $product->stock_actuel }}">
                                        {{ $product->name }}
                                        (stock: {{ $product->stock_actuel }} {{ $product->unite }})
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="lignes[0][quantite]" min="1" required placeholder="0" oninput="calculerSousTotal(0)" class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="lignes[0][prix_unitaire]" min="0" step="0.01" required placeholder="0.00" oninput="calculerSousTotal(0)" class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                            </td>
                            <td class="px-4 py-3">
                                <input type="date" name="lignes[0][date_expiration]" class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                            </td>
                            <td class="px-4 py-3 text-right">
                                <span id="sous-total-0" class="font-semibold text-gray-700">0 FCFA</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" onclick="supprimerLigne(0)" class="text-red-400 hover:text-red-600 transition" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Total général --}}
            <div class="flex justify-end mt-4 pt-4 border-t">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total général</p>
                    <p id="total-general" class="text-2xl font-bold text-purple-600">0 FCFA</p>
                </div>
            </div>
        </div>

        {{-- ── Boutons ──────────────────────────────────────── --}}
        <div class="flex justify-end gap-3 mb-8">
            <a href="{{ route('gestionnaire.stock') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition">
                Annuler
            </a>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Enregistrer l'entrée
            </button>
        </div>
    </form>
</div>

@php
$productsJson = $products->map(function($p) {
return [
'id' => $p->id,
'name' => $p->name,
'prix_achat' => (float) $p->prix_achat,
'stock' => $p->stock_actuel,
'unite' => $p->unite,
];
})->values()->toJson();
@endphp

<script>
    let ligneIndex = 1;
    const productsData = {
        !!$productsJson!!
    };

    function ajouterLigne() {
        const idx = ligneIndex++;
        const opts = productsData.map(p =>
            `<option value="${p.id}" data-prix="${p.prix_achat}" data-stock="${p.stock}">
            ${p.name} (stock: ${p.stock} ${p.unite})
        </option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.className = 'ligne-produit';
        tr.id = `ligne-${idx}`;
        tr.innerHTML = `
        <td class="px-4 py-3">
            <select name="lignes[${idx}][product_id]" required onchange="majPrix(this, ${idx})"
                class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                <option value="">-- Sélectionnez --</option>${opts}
            </select>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="lignes[${idx}][quantite]" min="1" required
                placeholder="0" oninput="calculerSousTotal(${idx})"
                class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
        </td>
        <td class="px-4 py-3">
            <input type="number" name="lignes[${idx}][prix_unitaire]" min="0" step="0.01" required
                placeholder="0.00" oninput="calculerSousTotal(${idx})"
                class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
        </td>
        <td class="px-4 py-3">
            <input type="date" name="lignes[${idx}][date_expiration]"
                class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm focus:ring-2 focus:ring-purple-500">
        </td>
        <td class="px-4 py-3 text-right">
            <span id="sous-total-${idx}" class="font-semibold text-gray-700">0 FCFA</span>
        </td>
        <td class="px-4 py-3 text-center">
            <button type="button" onclick="supprimerLigne(${idx})"
                class="text-red-400 hover:text-red-600 transition">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>`;
        document.getElementById('lignes-container').appendChild(tr);
    }

    function supprimerLigne(idx) {
        const lignes = document.querySelectorAll('.ligne-produit');
        if (lignes.length <= 1) {
            alert('Gardez au moins une ligne.');
            return;
        }
        document.getElementById(`ligne-${idx}`) ? .remove();
        majTotal();
    }

    function majPrix(select, idx) {
        const opt = select.options[select.selectedIndex];
        const prix = opt.dataset.prix || 0;
        const row = document.getElementById(`ligne-${idx}`);
        row.querySelector(`[name="lignes[${idx}][prix_unitaire]"]`).value = prix;
        calculerSousTotal(idx);
    }

    function calculerSousTotal(idx) {
        const row = document.getElementById(`ligne-${idx}`);
        if (!row) return;
        const qte = parseFloat(row.querySelector(`[name="lignes[${idx}][quantite]"]`) ? .value) || 0;
        const prix = parseFloat(row.querySelector(`[name="lignes[${idx}][prix_unitaire]"]`) ? .value) || 0;
        const total = qte * prix;
        const el = document.getElementById(`sous-total-${idx}`);
        if (el) el.textContent = new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
        majTotal();
    }

    function majTotal() {
        const spans = document.querySelectorAll('[id^="sous-total-"]');
        let total = 0;
        spans.forEach(s => {
            const val = s.textContent.replace(/\s/g, '').replace('FCFA', '').replace(',', '.');
            total += parseFloat(val) || 0;
        });
        document.getElementById('total-general').textContent =
            new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
    }

</script>
@endsection
