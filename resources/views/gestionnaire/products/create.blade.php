@extends('layouts.gestionnaire')

@section('title', 'Ajouter un Produit')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.products') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i>
            Retour aux produits
        </a>
        <h1 class="text-4xl font-bold text-gray-800">Ajouter un Nouveau Produit</h1>
        <p class="text-gray-600 mt-2">Remplissez le formulaire pour créer un nouveau produit</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Informations Générales -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informations Générales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom du Produit -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-box mr-2 text-blue-600"></i>Nom du Produit *
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror" placeholder="Ex: Riz blanc premium" required>
                        @error('name')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Code Barre -->
                    <div>
                        <label for="code_barre" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-barcode mr-2 text-blue-600"></i>Code Barre / SKU *
                        </label>
                        <input type="text" name="code_barre" id="code_barre" value="{{ old('code_barre') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('code_barre') border-red-500 @enderror" placeholder="Ex: 123456789" required>
                        @error('code_barre')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-folder mr-2 text-blue-600"></i>Catégorie *
                        </label>
                        <select name="category_id" id="category_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror" required>
                            <option value="">Sélectionner une catégorie</option>
                            {{-- @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                            </option>
                            @endforeach --}}
                        </select>
                        @error('category_id')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-blue-600"></i>Description
                        </label>
                        <textarea name="description" id="description" rows="4" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('description') border-red-500 @enderror" placeholder="Description détaillée du produit...">{{ old('description') }}</textarea>
                        @error('description')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unité de mesure -->
                    <div>
                        <label for="unite" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-ruler mr-2 text-blue-600"></i>Unité de Mesure *
                        </label>
                        <select name="unite" id="unite" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('unite') border-red-500 @enderror" required>
                            <option value="">Sélectionner une unité</option>
                            <option value="kg" {{ old('unite') == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                            <option value="l" {{ old('unite') == 'l' ? 'selected' : '' }}>Litre (l)</option>
                            <option value="pcs" {{ old('unite') == 'pcs' ? 'selected' : '' }}>Pièce (pcs)</option>
                            <option value="m" {{ old('unite') == 'm' ? 'selected' : '' }}>Mètre (m)</option>
                            <option value="box" {{ old('unite') == 'box' ? 'selected' : '' }}>Boîte (box)</option>
                            <option value="dozen" {{ old('unite') == 'dozen' ? 'selected' : '' }}>Douzaine (dozen)</option>
                        </select>
                        @error('unite')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-image mr-2 text-blue-600"></i>Image du Produit
                        </label>
                        <input type="file" name="image" id="image" accept="image/*" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('image') border-red-500 @enderror">
                        <p class="text-gray-500 text-xs mt-2">Formats acceptés: JPG, PNG, GIF (Max 2MB)</p>
                        @error('image')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Prix -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-money-bill text-green-600 mr-2"></i>Tarification
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Prix d'Achat -->
                    <div>
                        <label for="prix_achat" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-shopping-cart mr-2 text-green-600"></i>Prix d'Achat (FCFA) *
                        </label>
                        <input type="number" name="prix_achat" id="prix_achat" value="{{ old('prix_achat') }}" step="0.01" min="0" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('prix_achat') border-red-500 @enderror" placeholder="0.00" required>
                        @error('prix_achat')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prix de Vente -->
                    <div>
                        <label for="prix_vente" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-cash-register mr-2 text-green-600"></i>Prix de Vente (FCFA) *
                        </label>
                        <input type="number" name="prix_vente" id="prix_vente" value="{{ old('prix_vente') }}" step="0.01" min="0" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('prix_vente') border-red-500 @enderror" placeholder="0.00" required>
                        @error('prix_vente')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Marge -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-chart-line mr-2 text-green-600"></i>Marge (%)
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="number" id="marge" step="0.01" min="0" class="flex-1 px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-100" placeholder="Calculée automatiquement" disabled>
                            <span class="text-gray-600 font-semibold">%</span>
                        </div>
                        <p class="text-gray-500 text-xs mt-2">Calculée automatiquement</p>
                    </div>
                </div>
            </div>

            <!-- Stock -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-warehouse text-purple-600 mr-2"></i>Gestion du Stock
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stock Actuel -->
                    <div>
                        <label for="stock_actuel" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-boxes mr-2 text-purple-600"></i>Stock Actuel *
                        </label>
                        <input type="number" name="stock_actuel" id="stock_actuel" value="{{ old('stock_actuel', 0) }}" min="0" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('stock_actuel') border-red-500 @enderror" placeholder="0" required>
                        @error('stock_actuel')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock Minimum -->
                    <div>
                        <label for="stock_minimum" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-exclamation-triangle mr-2 text-purple-600"></i>Stock Minimum d'Alerte *
                        </label>
                        <input type="number" name="stock_minimum" id="stock_minimum" value="{{ old('stock_minimum', 10) }}" min="0" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('stock_minimum') border-red-500 @enderror" placeholder="10" required>
                        @error('stock_minimum')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 justify-end pt-4">
                <a href="{{ route('admin.products') }}" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition duration-300">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition duration-300">
                    <i class="fas fa-save mr-2"></i>Créer le Produit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Calculer la marge automatiquement
    document.getElementById('prix_achat').addEventListener('change', calculerMarge);
    document.getElementById('prix_vente').addEventListener('change', calculerMarge);

    function calculerMarge() {
        const prixAchat = parseFloat(document.getElementById('prix_achat').value) || 0;
        const prixVente = parseFloat(document.getElementById('prix_vente').value) || 0;

        if (prixAchat > 0) {
            const marge = ((prixVente - prixAchat) / prixAchat * 100).toFixed(2);
            document.getElementById('marge').value = marge;
        }
    }

</script>
@endsection
