@extends('layouts.app')

@section('title', 'Historique des Mouvements')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.stock') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-history mr-3 text-blue-600"></i>Historique des Mouvements
            </h1>
            <p class="text-gray-500 mt-1">Tous les mouvements de stock</p>
        </div>
    </div>

    {{-- ── Filtres (admin a filtre par utilisateur en plus) ── --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('admin.stock.history') }}" class="flex flex-wrap gap-3 items-end">
            <div class="min-w-36">
                <label class="text-xs text-gray-500 font-medium block mb-1">Type</label>
                <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="entree" {{ request('type') === 'entree'     ? 'selected' : '' }}>Entrées</option>
                    <option value="sortie" {{ request('type') === 'sortie'     ? 'selected' : '' }}>Sorties</option>
                    <option value="ajustement" {{ request('type') === 'ajustement' ? 'selected' : '' }}>Ajustements</option>
                </select>
            </div>
            <div class="flex-1 min-w-40">
                <label class="text-xs text-gray-500 font-medium block mb-1">Produit</label>
                <select name="product_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les produits</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            {{-- Filtre utilisateur (Admin uniquement) --}}
            <div class="min-w-40">
                <label class="text-xs text-gray-500 font-medium block mb-1">
                    <i class="fas fa-user-shield text-blue-400 mr-1"></i>Utilisateur
                </label>
                <select name="user_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->role }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-36">
                <label class="text-xs text-gray-500 font-medium block mb-1">Du</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="min-w-36">
                <label class="text-xs text-gray-500 font-medium block mb-1">Au</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-search mr-1"></i>Filtrer
                </button>
                <a href="{{ route('admin.stock.history') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- ── Tableau ───────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <span class="font-semibold text-gray-800">{{ $movements->total() }} mouvement(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Avant</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Mouvement</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Après</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Par</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motif / Réf.</th>
                        <th class="px-6 py-3 w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($movements as $mv)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-sm text-gray-600 whitespace-nowrap">
                            {{ $mv->created_at->format('d/m/Y') }}<br>
                            <span class="text-xs text-gray-400">{{ $mv->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $mv->type_mouvement === 'entree' ? 'bg-green-100 text-green-700' :
                                   ($mv->type_mouvement === 'sortie' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                                {{ $mv->type_mouvement_label }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            @if($mv->product)
                            <a href="{{ route('admin.stock.show', $mv->product) }}" class="text-sm font-medium text-blue-600 hover:underline">
                                {{ $mv->product->name }}
                            </a>
                            @else
                            <span class="text-sm text-gray-400">Produit supprimé</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $mv->quantite_avant }}</td>
                        <td class="px-6 py-3 text-center font-bold text-sm
                            {{ $mv->type_mouvement === 'entree' ? 'text-green-600' : ($mv->type_mouvement === 'sortie' ? 'text-red-600' : 'text-blue-600') }}">
                            {{ $mv->type_mouvement === 'entree' ? '+' : ($mv->type_mouvement === 'sortie' ? '-' : '±') }}{{ $mv->quantite_mouvement }}
                        </td>
                        <td class="px-6 py-3 text-center text-sm font-medium">{{ $mv->quantite_apres }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">
                            {{ $mv->user->name ?? '—' }}
                            @if($mv->user)
                            <span class="text-xs text-gray-400 block">{{ $mv->user->role }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-500">
                            {{ $mv->motif ?? $mv->reference ?? '—' }}
                        </td>
                        <td class="px-6 py-3 text-center">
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
                        <td colspan="9" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Aucun mouvement trouvé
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
@endsection
