<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestionnaire') - Gestion Stock</title>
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
            background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%);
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
                    <i class="fas fa-warehouse"></i>
                </div>
                <h2 class="text-xl font-bold">Espace Gestionnaire</h2>
                <p class="text-purple-200 text-sm">{{ auth()->user()->name }}</p>
            </div>

            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="{{ route('gestionnaire.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>

                <hr class="border-purple-400">
                <p class="text-purple-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Stock</p>

                <a href="{{ route('gestionnaire.stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.stock') ? 'active' : '' }}">
                    <i class="fas fa-warehouse w-5"></i>
                    <span>Gestion du Stock</span>
                </a>

                <a href="{{ route('gestionnaire.stock.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.stock.create') ? 'active' : '' }}">
                    <i class="fas fa-arrow-down w-5"></i>
                    <span>Nouvelle Entrée</span>
                </a>

                <a href="{{ route('gestionnaire.stock.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.stock.history') ? 'active' : '' }}">
                    <i class="fas fa-history w-5"></i>
                    <span>Historique</span>
                </a>

                <a href="{{ route('gestionnaire.stock.alerts') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.stock.alerts') ? 'active' : '' }}">
                    <i class="fas fa-bell w-5"></i>
                    <span>Alertes</span>
                </a>

                <hr class="border-purple-400">
                <p class="text-purple-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Catalogue</p>

                <a href="{{ route('gestionnaire.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.products*') ? 'active' : '' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span>Produits</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                    <i class="fas fa-folder w-5"></i>
                    <span>Catégories</span>
                </a>

                <hr class="border-purple-400">
                <p class="text-purple-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Rapports</p>

                <a href="{{ route('gestionnaire.reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('gestionnaire.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Rapports</span>
                </a>
            </nav>

            <!-- User Info at Bottom -->
            <div class="pt-8 border-t border-purple-400">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-purple-600 flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="text-sm">
                        <p class="font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-purple-200 text-xs uppercase">Gestionnaire</p>
                    </div>
                </div>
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
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">
                        @yield('title', 'Gestionnaire')
                    </h1>
                    <div class="flex items-center gap-4">
                        {{-- Alertes stock --}}
                        @php
                        $nbAlertes = 0; // Chargé via controller
                        @endphp
                        <a href="{{ route('gestionnaire.stock.alerts') }}" class="relative text-gray-600 hover:text-gray-800 transition">
                            <i class="fas fa-bell text-xl"></i>
                            @if($nbAlertes > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $nbAlertes > 9 ? '9+' : $nbAlertes }}
                            </span>
                            @endif
                        </a>
                    </div>
                </div>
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
