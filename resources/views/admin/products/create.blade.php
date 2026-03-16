@extends('layouts.app')

@section('title', 'Nouveau Produit')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.products') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-box-open mr-3 text-blue-600"></i>Nouveau Produit
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Nom --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nom du produit *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Amoxicilline 500mg" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Catégorie --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catégorie *</label>
                    <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('category_id') border-red-500 @enderror">
                        <option value="">-- Sélectionnez --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Code barre --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Code Barre</label>
                    <input type="text" name="code_barre" value="{{ old('code_barre') }}" placeholder="Ex: 3401597780127" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('code_barre') border-red-500 @enderror">
                    @error('code_barre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Prix achat --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Prix d'achat (FCFA) *</label>
                    <input type="number" name="prix_achat" value="{{ old('prix_achat') }}" min="0" step="1" required placeholder="0" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('prix_achat') border-red-500 @enderror">
                    @error('prix_achat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Prix vente --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Prix de vente (FCFA) *</label>
                    <input type="number" name="prix_vente" value="{{ old('prix_vente') }}" min="0" step="1" required placeholder="0" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('prix_vente') border-red-500 @enderror">
                    @error('prix_vente') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Stock actuel --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stock initial *</label>
                    <input type="number" name="stock_actuel" value="{{ old('stock_actuel', 0) }}" min="0" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('stock_actuel') border-red-500 @enderror">
                    @error('stock_actuel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Stock minimum --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Seuil d'alerte *</label>
                    <input type="number" name="stock_minimum" value="{{ old('stock_minimum', 5) }}" min="0" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('stock_minimum') border-red-500 @enderror">
                    @error('stock_minimum') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Unité --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Unité *</label>
                    <input type="text" name="unite" value="{{ old('unite', 'pièce') }}" required placeholder="pièce, kg, litre, boîte..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500
                               @error('unite') border-red-500 @enderror">
                    @error('unite') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Image --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Image (optionnel)</label>
                    <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Description (optionnel)</label>
                    <textarea name="description" rows="3" placeholder="Description du produit..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-6 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Créer le produit
                </button>
                <a href="{{ route('admin.products') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-6 py-2.5 rounded-lg transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
