<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - Gestion de Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        input:focus {
            animation: focusRing 0.3s ease-out;
        }

        @keyframes focusRing {
            0% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            }
        }

    </style>
</head>
<body class="bg-gradient-to-br from-blue-500 via-blue-600 to-purple-700 min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-10">
            <div class="inline-block bg-white rounded-full p-5 shadow-2xl mb-4 transform hover:scale-110 transition duration-300">
                <i class="fas fa-boxes text-5xl text-blue-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mt-4">Gestion de Stock</h1>
            <p class="text-blue-100 mt-2 text-lg">Créez votre compte</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 backdrop-blur-sm">

            <!-- Error Messages -->
            @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    <p class="text-red-700 font-semibold text-sm">Erreur d'inscription</p>
                </div>
                @foreach($errors->all() as $error)
                <p class="text-red-600 text-xs ml-6">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <p class="text-green-700 font-semibold text-sm">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Full Name Input -->
                <div class="group">
                    <label for="name" class="block text-gray-700 text-sm font-semibold mb-2 group-focus-within:text-blue-600 transition-colors">
                        <i class="fas fa-user mr-2 text-blue-600"></i>Nom complet
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-400 transition-all duration-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error('name') border-red-500 focus:border-red-500 @enderror" placeholder="Jean Dupont" required autofocus autocomplete="name">
                    @error('name')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="group">
                    <label for="email" class="block text-gray-700 text-sm font-semibold mb-2 group-focus-within:text-blue-600 transition-colors">
                        <i class="fas fa-envelope mr-2 text-blue-600"></i>Adresse Email
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-400 transition-all duration-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error('email') border-red-500 focus:border-red-500 @enderror" placeholder="vous@exemple.com" required autocomplete="email">
                    @error('email')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Phone Input (Optional) -->
                <div class="group">
                    <label for="phone" class="block text-gray-700 text-sm font-semibold mb-2 group-focus-within:text-blue-600 transition-colors">
                        <i class="fas fa-phone mr-2 text-blue-600"></i>Téléphone <span class="text-gray-500 text-xs">(optionnel)</span>
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-400 transition-all duration-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="+225 01 23 45 67 89" autocomplete="tel">
                    @error('phone')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="group">
                    <label for="password" class="block text-gray-700 text-sm font-semibold mb-2 group-focus-within:text-blue-600 transition-colors">
                        <i class="fas fa-lock mr-2 text-blue-600"></i>Mot de passe
                    </label>
                    <input type="password" name="password" id="password" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-400 transition-all duration-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error('password') border-red-500 focus:border-red-500 @enderror" placeholder="••••••••" required autocomplete="new-password">
                    @error('password')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Confirm Password Input -->
                <div class="group">
                    <label for="password_confirmation" class="block text-gray-700 text-sm font-semibold mb-2 group-focus-within:text-blue-600 transition-colors">
                        <i class="fas fa-lock-open mr-2 text-blue-600"></i>Confirmer le mot de passe
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-400 transition-all duration-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error('password_confirmation') border-red-500 focus:border-red-500 @enderror" placeholder="••••••••" required autocomplete="new-password">
                    @error('password_confirmation')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start py-2">
                    <label class="flex items-start cursor-pointer group">
                        <div class="relative mt-1">
                            <input type="checkbox" name="terms" id="terms" class="sr-only peer" required>
                            <div class="w-5 h-5 bg-gray-100 border-2 border-gray-300 rounded transition-all peer-checked:bg-blue-600 peer-checked:border-blue-600 group-hover:border-blue-400"></div>
                            <i class="fas fa-check text-white text-xs absolute top-1 left-1 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                        </div>
                        <span class="ml-3 text-xs text-gray-700 group-hover:text-gray-900 transition-colors leading-relaxed">
                            J'accepte les <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">conditions d'utilisation</a> et la <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">politique de confidentialité</a>
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:shadow-lg hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2 mt-8">
                    <i class="fas fa-user-plus"></i>S'inscrire
                </button>
            </form>

            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="px-2 bg-white text-gray-500">OU</span>
                </div>
            </div>

            <!-- Login Link -->
            <div class="text-center">
                <p class="text-gray-700 text-sm mb-4">
                    Vous avez déjà un compte ?
                </p>
                <a href="{{ route('login') }}" class="w-full block bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-3 px-4 rounded-xl transition-all duration-300 transform hover:shadow-md flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i>Se connecter
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-white text-sm opacity-80 flex items-center justify-center">
                <i class="fas fa-copyright mr-1"></i>2024 Gestion de Stock - Tous droits réservés
            </p>
        </div>
    </div>
</body>
</html>
