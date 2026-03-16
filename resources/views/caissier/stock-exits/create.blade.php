@extends('layouts.app')

@section('title', 'Enregistrer une Sortie de Stock')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('caissier.stock') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i>
            Retour à la gestion du stock
        </a>
        <h1 class="text-4xl font-bold text-gray-800">Enregistrer une Sortie de Stock</h1>
        <p class="text-gray-600 mt-2">Enregistrez les produits qui quittent l'inventaire</p>
    </div>

    <!-- Form -->
    <form action="{{ route('caissier.stock.adjust') }}" method="POST" class="bg-white rounded-lg shadow-lg p-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Colonne Gauche -->
            <div class="space-y-6">
                <!-- Type de Sortie -->
                <div>
                    <label for="exit_type" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-list mr-2 text-blue-600"></i>Type de Sortie *
                    </label>
                    <select name="exit_type" id="exit_type" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="">-- Sélectionner un type --</option>
                        <option value="sale">Vente</option>
                        <option value="damage">Produit endommagé</option>
                        <option value="loss">Perte/Casse</option>
                        <option value="return">Retour client</option>
                        <option value="other">Autre</option>
                    </select>
                    @error('exit_type')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Motif (selon le type) -->
                <div id="reasonField" style="display:none;">
                    <label for="reason" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-comment mr-2 text-blue-600"></i>Motif Détaillé
                    </label>
                    <textarea name="reason" id="reason" rows="3" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Décrivez les raisons de la sortie..."></textarea>
                </div>

                <!-- Référence Document -->
                <div>
                    <label for="reference" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-file-alt mr-2 text-blue-600"></i>Référence du Document
                    </label>
                    <input type="text" name="reference" id="reference" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Ex: Facture #001, BO #123...">
                </div>

                <!-- Responsable -->
                <div>
                    <label for="responsible" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-user mr-2 text-blue-600"></i>Responsable de la Sortie
                    </label>
                    <input type="text" name="responsible" id="responsible" value="{{ auth()->user()->name }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Votre nom">
                </div>

                <!-- Date et Heure -->
                <div>
                    <label for="exit_date" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-calendar mr-2 text-blue-600"></i>Date et Heure *
                    </label>
                    <input type="datetime-local" name="exit_date" id="exit_date" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
            </div>

            <!-- Colonne Droite -->
            <div class="space-y-6">
                <!-- Sélectionner les Produits -->
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <h3 class="text-lg font-bold text-blue-900 mb-4">
                        <i class="fas fa-cube mr-2"></i>Produits à Retirer
                    </h3>

                    <div id="productsContainer" class="space-y-3 max-h-96 overflow-y-auto">
                        <div class="flex gap-2">
                            <select class="flex-1 px-3 py-2 border border-gray-300 rounded-lg product-select">
                                <option value="">-- Sélectionner un produit --</option>
                                @forelse($products ?? [] as $product)
                                <option value="{{ $product->id }}" data-name="{{ $product->name }}" data-stock="{{ $product->stock_actuel }}">
                                    {{ $product->name }} (Stock: {{ $product->stock_actuel }})
                                </option>
                                @empty
                                <option disabled>Aucun produit disponible</option>
                                @endforelse
                            </select>
                            <input type="number" min="1" placeholder="Qté" class="w-20 px-3 py-2 border border-gray-300 rounded-lg product-quantity" value="1">
                            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition add-product-btn">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>

                        <div id="addedProducts" class="space-y-2">
                            <!-- Les produits ajoutés apparaîtront ici -->
                        </div>
                    </div>

                    <!-- Total Produits -->
                    <div class="mt-4 pt-4 border-t-2">
                        <p class="text-gray-700">
                            <span class="font-semibold">Total articles :</span>
                            <span id="totalItems" class="font-bold text-blue-600">0</span>
                        </p>
                    </div>
                </div>

                <!-- Input caché pour les produits -->
                <input type="hidden" id="productsInput" name="products" value="[]">
            </div>
        </div>

        <!-- Information -->
        <div class="mt-8 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4">
            <p class="text-yellow-800 text-sm">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Important :</strong> Toute sortie de stock réduira automatiquement le stock. Assurez-vous que les quantités sont exactes.
            </p>
        </div>

        <!-- Boutons d'Action -->
        <div class="mt-8 flex gap-4 justify-end">
            <a href="{{ route('caissier.stock') }}" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition">
                <i class="fas fa-times mr-2"></i>Annuler
            </a>
            <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition">
                <i class="fas fa-check-circle mr-2"></i>Confirmer la Sortie
            </button>
        </div>
    </form>
</div>

<script>
    let addedProducts = {};

    // Afficher/Masquer le champ motif selon le type de sortie
    document.getElementById('exit_type').addEventListener('change', function() {
        const reasonField = document.getElementById('reasonField');
        reasonField.style.display = ['damage', 'loss', 'return', 'other'].includes(this.value) ? 'block' : 'none';
    });

    // Ajouter un produit
    document.querySelector('.add-product-btn').addEventListener('click', function() {
        const select = document.querySelector('.product-select');
        const quantityInput = document.querySelector('.product-quantity');
        const productId = select.value;
        const quantity = parseInt(quantityInput.value) || 1;

        if (!productId) {
            alert('Sélectionnez un produit');
            return;
        }

        const option = select.options[select.selectedIndex];
        const productName = option.dataset.name;
        const maxStock = parseInt(option.dataset.stock);

        if (quantity > maxStock) {
            alert(`Quantité insuffisante. Stock disponible: ${maxStock}`);
            return;
        }

        addedProducts[productId] = {
            name: productName
            , quantity: quantity
            , stock: maxStock
        };
        updateProductsList();

        select.value = '';
        quantityInput.value = '1';
    });

    // Mettre à jour la liste des produits
    function updateProductsList() {
        const container = document.getElementById('addedProducts');
        const items = Object.entries(addedProducts);

        if (items.length === 0) {
            container.innerHTML = '<p class="text-gray-500 text-sm">Aucun produit ajouté</p>';
            document.getElementById('totalItems').textContent = '0';
            return;
        }

        container.innerHTML = items.map(([id, product]) => `
        <div class="flex items-center justify-between p-3 bg-white border rounded-lg">
            <div>
                <p class="font-semibold text-gray-900">${product.name}</p>
                <p class="text-xs text-gray-500">Qté: ${product.quantity}</p>
            </div>
            <button type="button" class="text-red-500 hover:text-red-700 remove-product" data-product-id="${id}">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `).join('');

        // Événements de suppression
        document.querySelectorAll('.remove-product').forEach(btn => {
            btn.addEventListener('click', function() {
                delete addedProducts[this.dataset.productId];
                updateProductsList();
            });
        });

        // Total
        const totalQty = Object.values(addedProducts).reduce((sum, p) => sum + p.quantity, 0);
        document.getElementById('totalItems').textContent = totalQty;

        // Mettre à jour l'input caché
        const productsArray = Object.entries(addedProducts).map(([id, product]) => ({
            product_id: id
            , quantity: product.quantity
        }));
        document.getElementById('productsInput').value = JSON.stringify(productsArray);
    }

    // Validation du formulaire
    document.querySelector('form').addEventListener('submit', function(e) {
        if (Object.keys(addedProducts).length === 0) {
            e.preventDefault();
            alert('Ajoutez au moins un produit à la sortie');
        }
    });

</script>
@endsection
