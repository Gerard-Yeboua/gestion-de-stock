@extends('layouts.app')

@section('title', 'Journal des Activités')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-history mr-3 text-blue-600"></i>Journal des Activités
            </h1>
            <p class="text-gray-500 mt-1">Toutes les actions effectuées par les utilisateurs</p>
        </div>
        <form method="POST" action="{{ route('admin.activity-logs.destroy-all') }}" onsubmit="return confirm('Supprimer TOUS les logs ? Cette action est irréversible.')">
            @csrf @method('DELETE')
            <button type="submit" class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600
                       border border-red-200 font-medium px-4 py-2 rounded-lg text-sm transition">
                <i class="fas fa-trash-alt"></i> Vider les logs
            </button>
        </form>
    </div>

    {{-- ── Stats ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
            <p class="text-xs text-gray-400 font-semibold uppercase">Total logs</p>
            <p class="text-3xl font-black text-gray-900 mt-1">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
            <p class="text-xs text-gray-400 font-semibold uppercase">Aujourd'hui</p>
            <p class="text-3xl font-black text-green-600 mt-1">{{ $stats['today'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 border-l-4 border-purple-500">
            <p class="text-xs text-gray-400 font-semibold uppercase">Cette semaine</p>
            <p class="text-3xl font-black text-purple-600 mt-1">{{ $stats['this_week'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 border-l-4 border-amber-500">
            <p class="text-xs text-gray-400 font-semibold uppercase">Connexions aujourd'hui</p>
            <p class="text-3xl font-black text-amber-600 mt-1">{{ $stats['connections'] }}</p>
        </div>
    </div>

    {{-- ── Filtres ──────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <form method="GET" action="{{ route('admin.activity-logs') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3 items-end">

            <div>
                <label class="text-xs text-gray-500 font-medium block mb-1">Utilisateur</label>
                <select name="user_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ ucfirst($user->role) }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs text-gray-500 font-medium block mb-1">Action</label>
                <select name="action" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Toutes</option>
                    @foreach($actions as $action)
                    <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                        {{ ucfirst($action) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs text-gray-500 font-medium block mb-1">Module</label>
                <select name="module" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($modules as $module)
                    <option value="{{ $module }}" {{ request('module') === $module ? 'selected' : '' }}>
                        {{ ucfirst($module) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs text-gray-500 font-medium block mb-1">Du</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-xs text-gray-500 font-medium block mb-1">Au</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.activity-logs') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium text-center">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>

        {{-- Recherche texte --}}
        <form method="GET" action="{{ route('admin.activity-logs') }}" class="mt-3">
            @foreach(request()->except('search', 'page') as $key => $val)
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher dans la description, module, IP..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    Rechercher
                </button>
            </div>
        </form>
    </div>

    {{-- ── Tableau ───────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Date & Heure</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Action</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Module</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">IP</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                            <p class="font-medium text-gray-700">{{ $log->created_at->format('d/m/Y') }}</p>
                            <p>{{ $log->created_at->format('H:i:s') }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @if($log->user)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                    @if($log->user->role === 'admin') bg-red-100 text-red-700
                                    @elseif($log->user->role === 'gestionnaire') bg-purple-100 text-purple-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-800">{{ $log->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ ucfirst($log->user->role) }}</p>
                                </div>
                            </div>
                            @else
                            <span class="text-xs text-gray-400 italic">Système</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php $color = $log->action_color; @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold
                                bg-{{ $color }}-100 text-{{ $color }}-700">
                                <i class="fas fa-{{ $log->action_icon }} text-xs"></i>
                                {{ $log->action_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium">
                                {{ ucfirst($log->module) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 max-w-xs">
                            <p class="truncate">{{ $log->description }}</p>
                            @if($log->old_values || $log->new_values)
                            <button onclick="toggleDetails({{ $log->id }})" class="text-xs text-blue-500 hover:underline mt-0.5">
                                Voir détails
                            </button>
                            <div id="details-{{ $log->id }}" class="hidden mt-2 text-xs">
                                @if($log->old_values)
                                <p class="text-red-500 font-semibold">Avant :</p>
                                <pre class="bg-red-50 rounded p-1 overflow-auto max-h-20">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @endif
                                @if($log->new_values)
                                <p class="text-green-600 font-semibold mt-1">Après :</p>
                                <pre class="bg-green-50 rounded p-1 overflow-auto max-h-20">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @endif
                            </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs font-mono text-gray-500">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.activity-logs.destroy', $log->id) }}" onsubmit="return confirm('Supprimer ce log ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600 text-xs">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <i class="fas fa-history text-4xl mb-3 block opacity-30"></i>
                            <p class="font-medium">Aucune activité enregistrée</p>
                            <p class="text-xs mt-1">Les logs apparaîtront ici automatiquement</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function toggleDetails(id) {
        const el = document.getElementById('details-' + id);
        el.classList.toggle('hidden');
    }

</script>
@endsection
