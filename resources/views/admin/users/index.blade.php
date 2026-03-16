@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">Gestion des Utilisateurs</h1>
            <p class="text-gray-600 mt-2">Gérez les comptes et les rôles</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300 flex items-center gap-2">
            <i class="fas fa-user-plus"></i>
            Ajouter un Utilisateur
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <p>{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('admin.users') }}" method="GET" class="flex gap-4 flex-wrap">
            <div class="flex-1 min-w-[250px]">
                <input type="text" name="search" placeholder="Rechercher par nom ou email..." value="{{ request('search') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex-1 min-w-[250px]">
                <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les rôles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="gestionnaire" {{ request('role') == 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                    <option value="caissier" {{ request('role') == 'caissier' ? 'selected' : '' }}>Caissier</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-search mr-2"></i>Rechercher
            </button>
            @if(request('search') || request('role'))
            <a href="{{ route('admin.users') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-times mr-2"></i>Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Utilisateur</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Rôle</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Téléphone</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Créé le</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users ?? [] as $user)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">ID: #{{ $user->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            <span class="text-sm">{{ $user->email }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($user->role === 'admin') bg-red-100 text-red-800
                                @elseif($user->role === 'gestionnaire') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($user->role ?? 'user') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            {{ $user->phone ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            <span class="text-sm">{{ $user->created_at->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded transition" title="Éditer">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded transition" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-600 text-lg mb-4">Aucun utilisateur trouvé</p>
                                <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                                    <i class="fas fa-user-plus mr-2"></i>Ajouter le premier utilisateur
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($users) && method_exists($users, 'links'))
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Utilisateurs</p>
                    <p class="text-3xl font-bold text-gray-800">{{ count($users ?? []) }}</p>
                </div>
                <i class="fas fa-users text-4xl text-blue-400 opacity-20"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Admins</p>
                    <p class="text-3xl font-bold text-red-600">
                        @if(isset($users))
                        {{ collect($users)->where('role', 'admin')->count() }}
                        @else
                        0
                        @endif
                    </p>
                </div>
                <i class="fas fa-crown text-4xl text-red-400 opacity-20"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Gestionnaires</p>
                    <p class="text-3xl font-bold text-blue-600">
                        @if(isset($users))
                        {{ collect($users)->where('role', 'gestionnaire')->count() }}
                        @else
                        0
                        @endif
                    </p>
                </div>
                <i class="fas fa-cogs text-4xl text-blue-400 opacity-20"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Caissiers</p>
                    <p class="text-3xl font-bold text-green-600">
                        @if(isset($users))
                        {{ collect($users)->where('role', 'caissier')->count() }}
                        @else
                        0
                        @endif
                    </p>
                </div>
                <i class="fas fa-cash-register text-4xl text-green-400 opacity-20"></i>
            </div>
        </div>
    </div>
</div>
@endsection
