@extends('layouts.app')

@section('title', 'Ajouter un Utilisateur')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.users') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left"></i>
            Retour aux utilisateurs
        </a>
        <h1 class="text-4xl font-bold text-gray-800">Ajouter un Nouvel Utilisateur</h1>
        <p class="text-gray-600 mt-2">Remplissez le formulaire pour créer un nouveau compte</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Informations Générales -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-user mr-2 text-blue-600"></i>Informations Personnelles
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom Complet -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-blue-600"></i>Nom Complet *
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror" placeholder="Ex: Jean Dupont" required>
                        @error('name')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-blue-600"></i>Adresse Email *
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror" placeholder="jean@exemple.com" required>
                        @error('email')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-blue-600"></i>Téléphone (Optionnel)
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="+225 01 23 45 67 89">
                        @error('phone')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-lock mr-2 text-green-600"></i>Sécurité
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-key mr-2 text-green-600"></i>Mot de Passe *
                        </label>
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('password') border-red-500 @enderror" placeholder="Minimum 8 caractères" required>
                        <p class="text-gray-500 text-xs mt-2">Minimum 8 caractères avec majuscules, minuscules et chiffres</p>
                        @error('password')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmation Mot de passe -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-check mr-2 text-green-600"></i>Confirmer le Mot de Passe *
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Répétez le mot de passe" required>
                        @error('password_confirmation')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Rôle et Permissions -->
            <div class="border-b-2 border-gray-200 pb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-shield-alt mr-2 text-purple-600"></i>Rôle et Permissions
                </h2>

                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-4">
                        <i class="fas fa-crown mr-2 text-purple-600"></i>Sélectionnez un Rôle *
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Admin -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }} class="sr-only peer" required>
                            <div class="p-4 bg-red-50 border-2 border-red-200 rounded-lg peer-checked:border-red-600 peer-checked:bg-red-100 transition group-hover:border-red-400">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-crown text-2xl text-red-600"></i>
                                    <span class="font-bold text-red-800">Admin</span>
                                </div>
                                <p class="text-xs text-red-700">
                                    Accès complet au système, gestion complète des utilisateurs et des paramètres.
                                </p>
                            </div>
                        </label>

                        <!-- Gestionnaire -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="gestionnaire" {{ old('role') == 'gestionnaire' ? 'checked' : '' }} class="sr-only peer" required>
                            <div class="p-4 bg-blue-50 border-2 border-blue-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-100 transition group-hover:border-blue-400">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-cogs text-2xl text-blue-600"></i>
                                    <span class="font-bold text-blue-800">Gestionnaire</span>
                                </div>
                                <p class="text-xs text-blue-700">
                                    Gestion du stock et des produits, suivi des mouvements d'inventaire.
                                </p>
                            </div>
                        </label>

                        <!-- Caissier -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="caissier" {{ old('role') == 'caissier' ? 'checked' : '' }} class="sr-only peer" required>
                            <div class="p-4 bg-green-50 border-2 border-green-200 rounded-lg peer-checked:border-green-600 peer-checked:bg-green-100 transition group-hover:border-green-400">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-cash-register text-2xl text-green-600"></i>
                                    <span class="font-bold text-green-800">Caissier</span>
                                </div>
                                <p class="text-xs text-green-700">
                                    Gestion des ventes et des transactions, consultation du catalogue.
                                </p>
                            </div>
                        </label>
                    </div>

                    @error('role')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 justify-end pt-4">
                <a href="{{ route('admin.users') }}" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition duration-300">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition duration-300">
                    <i class="fas fa-save mr-2"></i>Créer l'Utilisateur
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Password strength indicator
    document.getElementById('password').addEventListener('input', function(e) {
        const password = e.target.value;
        const confirmPassword = document.getElementById('password_confirmation');

        if (password.length > 0) {
            // Auto-fill confirmation if they match
            if (confirmPassword.value && password !== confirmPassword.value) {
                confirmPassword.classList.add('border-red-500');
            } else {
                confirmPassword.classList.remove('border-red-500');
            }
        }
    });

    document.getElementById('password_confirmation').addEventListener('input', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = e.target.value;

        if (password !== confirmPassword && confirmPassword.length > 0) {
            e.target.classList.add('border-red-500');
        } else {
            e.target.classList.remove('border-red-500');
        }
    });

</script>
@endsection
