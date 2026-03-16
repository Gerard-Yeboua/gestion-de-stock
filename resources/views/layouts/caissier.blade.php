<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Caissier') - Gestion Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            background-color: #f3f4f6;
        }

        .main-wrapper {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 256px;
            overflow-y: auto;
            z-index: 40;
        }

        .sidebar a {
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left: 4px solid white;
        }

        .main-content {
            margin-left: 256px;
            display: flex;
            flex-direction: column;
            flex: 1;
            height: 100vh;
        }

        .navbar {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 30;
            flex-shrink: 0;
        }

        .content-area {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .footer {
            flex-shrink: 0;
            background: white;
            border-top: 1px solid #e5e7eb;
        }

        /* Scrollbar styling */
        .content-area::-webkit-scrollbar {
            width: 8px;
        }

        .content-area::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .content-area::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .content-area::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

    </style>
</head>
<body>
    <div class="main-wrapper">
        <!-- Sidebar (Fixed) -->
        <div class="sidebar text-white p-6 space-y-8">
            <!-- Logo -->
            <div class="text-center">
                <div class="text-4xl font-bold mb-2">
                    <i class="fas fa-cash-register"></i>
                </div>
                <h2 class="text-xl font-bold">Espace Caissier</h2>
                <p class="text-green-100 text-sm">{{ auth()->user()->name }}</p>
            </div>

            <!-- Navigation (uniquement ce que le caissier peut voir) -->
            <nav class="space-y-2">
                <a href="{{ route('caissier.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('caissier.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>

                <hr class="border-green-400">
                <p class="text-green-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Ventes</p>

                <a href="{{ route('caissier.sales.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('caissier.sales.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span>Nouvelle Vente</span>
                </a>

                <a href="{{ route('caissier.sales.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('caissier.sales.index') ? 'active' : '' }}">
                    <i class="fas fa-list w-5"></i>
                    <span>Historique Ventes</span>
                </a>

                <hr class="border-green-400">
                <p class="text-green-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Catalogue</p>

                <a href="{{ route('caissier.catalog') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('caissier.catalog') ? 'active' : '' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span>Produits disponibles</span>
                </a>
            </nav>

            <!-- Déconnexion -->
            <div class="pt-8 border-t border-green-400">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-red-500 transition text-left text-sm">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Navbar (Fixed at top) -->
            <div class="navbar px-8 py-4">
                <h1 class="text-2xl font-bold text-gray-800">
                    @yield('title', 'Caissier')
                </h1>
            </div>

            <!-- Scrollable Content Area -->
            <div class="content-area p-6">
                @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer (Sticky at bottom) -->
            <footer class="footer px-8 py-4 text-center text-gray-600 text-sm">
                <p>&copy; {{ date('Y') }} Gestion de Stock.</p>
            </footer>
        </div>
    </div>
</body>
</html>
