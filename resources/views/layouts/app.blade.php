<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion de Stock') - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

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
            background: linear-gradient(135deg, #667eea 0%, #220EBC 100%);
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

        .btn-primary {
            @apply bg-blue-600 hover: bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition;
        }

        .btn-secondary {
            @apply bg-gray-200 hover: bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition;
        }

        .btn-danger {
            @apply bg-red-600 hover: bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition;
        }

        .alert-success {
            @apply bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded;
        }

        .alert-error {
            @apply bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded;
        }

        .alert-warning {
            @apply bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded;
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
        <div class="sidebar p-6 space-y-8">
            <!-- Logo -->
            <div class="text-center">
                <div class="text-4xl font-bold mb-2 text-white">
                    <i class="fas fa-boxes"></i>
                </div>
                <h2 class="text-xl font-bold text-white">Gestion Stock</h2>
                <p class="text-blue-100 text-sm">Système de Gestion</p>
            </div>

            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>

                <hr class="border-blue-400">

                <p class="text-blue-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Gestion</p>

                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span>Produits</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.categories.index*') ? 'active' : '' }}">
                    <i class="fas fa-folder w-5"></i>
                    <span>Catégories</span>
                </a>

                <a href="{{ route('admin.stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.stock*') ? 'active' : '' }}">
                    <i class="fas fa-warehouse w-5"></i>
                    <span>Stock</span>
                </a>

                <hr class="border-blue-400">

                <p class="text-blue-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Transactions</p>

                <a href="{{ route('admin.purchases') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.purchases*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Achats</span>
                </a>

                <a href="{{ route('admin.sales') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.sales*') ? 'active' : '' }}">
                    <i class="fas fa-cash-register w-5"></i>
                    <span>Ventes</span>
                </a>

                <hr class="border-blue-400">

                <p class="text-blue-200 text-xs font-bold px-4 py-2 uppercase tracking-wider">Admin</p>

                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>Utilisateurs</span>
                </a>

                <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Rapports</span>
                </a>

                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog w-5"></i>
                    <span>Paramètres</span>
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Journal d'activité</span>
                </a>
            </nav>

            <!-- User Info at Bottom -->
            <div class="pt-8 border-t border-blue-400">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-blue-600 flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="text-sm">
                        <p class="font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-blue-200 text-xs uppercase">{{ auth()->user()->role ?? 'Utilisateur' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-red-500 transition text-left text-sm text-white">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Navbar (Fixed at top) -->
            <div class="navbar">
                <div class="flex justify-between items-center px-8 py-4">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-@yield('icon', 'cog') text-blue-600 mr-2"></i>
                            @yield('title', 'Gestion de Stock')
                        </h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="relative text-gray-600 hover:text-gray-800 transition">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute top-0 right-0 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                        </button>
                        <button class="relative text-gray-600 hover:text-gray-800 transition">
                            <i class="fas fa-envelope text-xl"></i>
                            <span class="absolute top-0 right-0 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">2</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Scrollable Content Area -->
            <div class="content-area">
                @yield('content')
            </div>

            <!-- Footer (Sticky at bottom) -->
            <footer class="footer px-8 py-4 text-center text-gray-600 text-sm">
                <p>&copy; {{ date('Y') }} Gestion de Stock. Tous droits réservés.</p>
            </footer>
        </div>
    </div>

    <!-- Toast Notifications -->
    @if(session('success'))
    <div id="toast" class="fixed bottom-4 right-4 alert-success shadow-lg rounded animate-pulse z-50">
        <div class="flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div id="toast" class="fixed bottom-4 right-4 alert-error shadow-lg rounded animate-pulse z-50">
        <div class="flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <script>
        // Remove toast after 5 seconds
        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => {
                toast.style.display = 'none';
            }, 5000);
        }

        // Confirm delete
        function confirmDelete(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        }

    </script>
</body>
</html>
