@extends('layouts.caissier')

@section('title', 'Nouvelle Vente')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('caissier.sales.create') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i>
            Retour aux ventes
        </a>
        <h1 class="text-4xl font-bold text-gray-800">Créez une nouvelle transaction de vente</h1>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Produits Disponibles -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-cube mr-2 text-blue-600"></i>Sélectionner les Produits
                </h2>

                <!-- Recherche -->
                <div class="mb-6">
                    <input type="text" id="searchProducts" placeholder="Rechercher un produit..." class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Produits -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($products ?? [] as $product)
                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-blue-500 hover:shadow-md transition cursor-pointer product-card" data-product="{{ json_encode(['id' => $product->id, 'name' => $product->name, 'price' => $product->prix_vente, 'code' => $product->code_barre]) }}">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $product->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $product->code_barre }}</p>
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded">
                                Stock: {{ $product->stock_actuel ?? 0 }}
                            </span>
                        </div>
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-lg font-bold text-green-600">{{ number_format($product->prix_vente ?? 0, 0, ',', ' ') }} FCFA</p>
                                <p class="text-xs text-gray-500">Par unité</p>
                            </div>
                            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition add-to-cart" data-product-id="{{ $product->id }}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 text-center py-8">
                        <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">Aucun produit disponible</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Résumé du Panier -->
        <div class="lg:col-span-1">
            <form action="{{ route('caissier.sales.store') }}" method="POST" id="saleForm" class="sticky top-4">
                @csrf
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-shopping-cart mr-2 text-green-600"></i>Panier
                    </h2>

                    <!-- Articles du Panier -->
                    <div id="cartItems" class="space-y-3 mb-6 max-h-96 overflow-y-auto">
                        <div class="text-center py-6 text-gray-500">
                            <i class="fas fa-shopping-cart text-3xl mb-2 opacity-50"></i>
                            <p>Panier vide</p>
                        </div>
                    </div>

                    <!-- Totaux -->
                    <div class="bg-gray-50 rounded-lg p-4 space-y-3 mb-6 border-t-2 pt-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Sous-total :</span>
                            <span id="subtotal" class="font-semibold">0 FCFA</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>TVA (18%) :</span>
                            <span id="tax" class="font-semibold">0 FCFA</span>
                        </div>
                        <div class="flex justify-between text-2xl font-bold text-green-600 border-t-2 pt-3">
                            <span>Total :</span>
                            <span id="total">0 FCFA</span>
                        </div>
                    </div>

                    <!-- Champs cachés pour les articles -->
                    <input type="hidden" id="cartItemsInput" name="items" value="[]">

                    <!-- Informations Client -->
                    <div class="space-y-4 mb-6 pb-6 border-b-2">
                        <div>
                            <label for="customer_name" class="block text-sm font-semibold text-gray-700 mb-2">Nom du Client (Optionnel)</label>
                            <input type="text" name="customer_name" id="customer_name" class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Ex: Mr. Dupont">
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-semibold text-gray-700 mb-2">Téléphone (Optionnel)</label>
                            <input type="text" name="customer_phone" id="customer_phone" class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="+225 01 23 45 67">
                        </div>
                    </div>

                    <!-- Boutons d'Action -->
                    <div class="space-y-3">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition" id="completeBtn" disabled>
                            <i class="fas fa-check-circle mr-2"></i>Valider la Vente
                        </button>
                        <button type="button" onclick="resetCart()" class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i>Vider le Panier
                        </button>
                        <a href="{{ route('caissier.sales.index') }}" class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 rounded-lg transition">
                            <i class="fas fa-arrow-left mr-2"></i>Annuler
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // État du panier
    let cart = {};

    // Ajouter au panier
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const card = this.closest('.product-card');
            const product = JSON.parse(card.dataset.product);

            if (!cart[productId]) {
                cart[productId] = {
                    ...product
                    , quantity: 0
                };
            }

            cart[productId].quantity += 1;
            updateCart();

            // Animation
            this.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-plus"></i>';
            }, 500);
        });
    });

    // Mettre à jour l'affichage du panier
    function updateCart() {
        const cartItemsDiv = document.getElementById('cartItems');
        const items = Object.values(cart);

        if (items.length === 0) {
            cartItemsDiv.innerHTML = `
            <div class="text-center py-6 text-gray-500">
                <i class="fas fa-shopping-cart text-3xl mb-2 opacity-50"></i>
                <p>Panier vide</p>
            </div>
        `;
            document.getElementById('completeBtn').disabled = true;
            updateTotals();
            return;
        }

        document.getElementById('completeBtn').disabled = false;

        cartItemsDiv.innerHTML = items.map(item => `
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
            <div class="flex-1">
                <p class="font-semibold text-gray-900">${item.name.substring(0, 25)}</p>

                <p class="text-sm text-gray-500">${item.price.toLocaleString('fr-FR')} FCFA × <input type="number" min="1" value="${item.quantity}" data-product-id="${item.id}" class="w-12 px-2 py-1 border rounded quantity-input" style=""></p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">${(item.price * item.quantity).toLocaleString('fr-FR')} FCFA</p>
                <button type="button" class="text-red-500 hover:text-red-700 text-sm mt-1 remove-item" data-product-id="${item.id}">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');

        // Événements pour quantité
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const productId = this.dataset.productId;
                const qty = parseInt(this.value) || 1;
                cart[productId].quantity = qty;
                updateCart();
            });
        });

        // Événements pour suppression
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                delete cart[this.dataset.productId];
                updateCart();
            });
        });

        updateTotals();
    }

    // Calculer les totaux
    function updateTotals() {
        const items = Object.values(cart);
        const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * 0.18;
        const total = subtotal + tax;

        document.getElementById('subtotal').textContent = subtotal.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('tax').textContent = tax.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('total').textContent = total.toLocaleString('fr-FR') + ' FCFA';

        // Mettre à jour l'input caché
        const cartData = items.map(item => ({
            product_id: item.id
            , quantity: item.quantity
            , unit_price: item.price
            , total: item.price * item.quantity
        }));
        document.getElementById('cartItemsInput').value = JSON.stringify(cartData);
    }

    // Réinitialiser le panier
    function resetCart() {
        if (Object.keys(cart).length === 0) return;
        if (!confirm('Êtes-vous sûr de vouloir vider le panier ?')) return;

        cart = {};
        updateCart();
    }

    // Validation du formulaire
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        if (Object.keys(cart).length === 0) {
            e.preventDefault();
            alert('Le panier est vide !');
            return false;
        }
    });

    // Recherche de produits
    document.getElementById('searchProducts').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            const name = card.querySelector('h3').textContent.toLowerCase();
            const code = card.querySelector('p').textContent.toLowerCase();
            card.style.display = (name.includes(searchTerm) || code.includes(searchTerm)) ? '' : 'none';
        });
    });

</script>
@endsection
