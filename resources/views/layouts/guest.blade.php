<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gestion de Stock') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-600 via-blue-500 to-purple-600">
        <!-- Logo et Titre -->
        <div class="text-center mb-8">
            <a href="/">
                <div class="inline-block bg-white rounded-full p-5 shadow-xl mb-4">
                    <i class="fas fa-boxes text-6xl text-blue-600"></i>
                </div>
                <h1 class="text-5xl font-bold text-white mb-2">Gestion de Stock</h1>
                <p class="text-blue-100 text-lg">Connectez-vous à votre compte</p>
            </a>
        </div>

        <!-- Card du formulaire -->
        <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-2xl">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-white text-sm flex items-center justify-center">
                <i class="far fa-copyright mr-2"></i>
                {{ date('Y') }} Gestion de Stock - Tous droits réservés
            </p>
        </div>
    </div>
</body>
</html>
