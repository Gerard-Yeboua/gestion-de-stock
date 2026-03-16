@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-folder mr-3 text-blue-600"></i>Catégories
            </h1>
            <p class="text-gray-500 mt-1">
                <span class="font-semibold text-blue-600">{{ $totalCategories }}</span> catégorie(s) ·
                <span class="font-semibold text-green-600">{{ $totalProduits }}</span> produit(s) au total
            </p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-plus"></i> Nouvelle Catégorie
        </a>
    </div>

    {{-- ── Tableau ───────────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Produits</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valeur Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-folder text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $category->name }}</p>
                                    @if($category->description)
                                    <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($category->description, 50) }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                                {{ $category->products_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm font-medium text-gray-700">
                            {{ number_format($category->stock_total, 0, ',', ' ') }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-green-600">
                            {{ number_format($category->valeur_stock, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.categories.show', $category) }}" class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-yellow-600 hover:text-yellow-800" title="Modifier">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer « {{ $category->name }} » ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-folder-open text-5xl mb-3 block"></i>
                            <p class="font-medium">Aucune catégorie créée</p>
                            <a href="{{ route('admin.categories.create') }}" class="inline-block mt-3 text-blue-600 hover:underline text-sm">
                                Créer la première catégorie →
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
        <div class="px-6 py-4 border-t">{{ $categories->links() }}</div>
        @endif
    </div>
</div>
@endsection
