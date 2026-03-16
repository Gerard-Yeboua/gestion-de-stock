@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i>Dashboard Administrateur
            </h1>
            <p class="text-gray-500 mt-1">Vue d'ensemble — {{ now()->translatedFormat('l d F Y') }}</p>
        </div>
        <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
            <i class="fas fa-circle text-green-400 mr-1"></i>Système opérationnel
        </span>
    </div>

    {{-- ── Stats Cards ──────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Utilisateurs</p>
                    <p class="text-4xl font-black text-gray-900 mt-1">{{ $totalUsers }}</p>
                    <p class="text-xs text-gray-400 mt-1">Total des comptes</p>
                </div>
                <div class="bg-blue-100 rounded-2xl p-4">
                    <i class="fas fa-users text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-emerald-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Produits</p>
                    <p class="text-4xl font-black text-gray-900 mt-1">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-400 mt-1">En catalogue</p>
                </div>
                <div class="bg-emerald-100 rounded-2xl p-4">
                    <i class="fas fa-box text-2xl text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-amber-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alertes Stock</p>
                    <p class="text-4xl font-black text-amber-600 mt-1">{{ $lowStock }}</p>
                    <p class="text-xs text-gray-400 mt-1">Produits sous seuil</p>
                </div>
                <div class="bg-amber-100 rounded-2xl p-4">
                    <i class="fas fa-exclamation-triangle text-2xl text-amber-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-violet-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Valeur Stock</p>
                    <p class="text-2xl font-black text-violet-600 mt-1">
                        {{ number_format($stockValue, 0, ',', ' ') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">FCFA — Inventaire</p>
                </div>
                <div class="bg-violet-100 rounded-2xl p-4">
                    <i class="fas fa-coins text-2xl text-violet-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Graphiques ligne 1 : Ventes 7j + Mouvements 7j ─── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Graphique ventes 7 derniers jours --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Ventes — 7 derniers jours</h2>
                    <p class="text-xs text-gray-400">Montant total par jour en FCFA</p>
                </div>
                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">
                    <i class="fas fa-chart-line mr-1"></i>Ventes
                </span>
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="chartVentes"></canvas>
            </div>
        </div>

        {{-- Graphique mouvements stock 7j --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Mouvements Stock — 7 jours</h2>
                    <p class="text-xs text-gray-400">Entrées vs Sorties par jour</p>
                </div>
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-semibold">
                    <i class="fas fa-exchange-alt mr-1"></i>Stock
                </span>
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="chartMouvements"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Graphiques ligne 2 : Donut catégories + Top produits ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Donut répartition stock par catégorie --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Stock par Catégorie</h2>
                    <p class="text-xs text-gray-400">Valeur de l'inventaire par catégorie</p>
                </div>
                <span class="text-xs bg-violet-100 text-violet-700 px-2 py-1 rounded-full font-semibold">
                    <i class="fas fa-chart-pie mr-1"></i>Répartition
                </span>
            </div>
            <div class="flex items-center gap-4">
                <div style="position: relative; width: 180px; height: 180px; flex-shrink: 0;">
                    <canvas id="chartCategories"></canvas>
                </div>
                <div class="flex-1 space-y-2" id="legendeCategories"></div>
            </div>
        </div>

        {{-- Barres horizontales top produits --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Top 5 Produits en Stock</h2>
                    <p class="text-xs text-gray-400">Produits avec le plus de stock actuel</p>
                </div>
                <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full font-semibold">
                    <i class="fas fa-trophy mr-1"></i>Top 5
                </span>
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="chartTopProduits"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Activités récentes + Alertes ────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Activités récentes --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-bold text-gray-900">
                    <i class="fas fa-history mr-2 text-blue-500"></i>Activités Récentes
                </h2>
            </div>
            <div class="space-y-3">
                @forelse($recentActivities as $activity)
                <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $activity['icon'] }} text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $activity['title'] }}</p>
                        <p class="text-xs text-gray-500">{{ $activity['description'] }}</p>
                    </div>
                    <span class="text-xs text-gray-400 flex-shrink-0">{{ $activity['time'] }}</span>
                </div>
                @empty
                <div class="text-center py-6 text-gray-400">
                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                    <p class="text-sm">Aucune activité récente</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Produits en alerte --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-bold text-gray-900">
                    <i class="fas fa-exclamation-circle mr-2 text-red-500"></i>Produits en Alerte
                </h2>
                <a href="{{ route('admin.stock.alerts') }}" class="text-xs text-blue-600 hover:underline">Voir tout →</a>
            </div>
            <div class="space-y-2">
                @forelse($lowStockProducts as $product)
                <div class="flex items-center justify-between p-2 rounded-lg bg-gray-50">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg {{ $product->stock_actuel <= 0 ? 'bg-red-100' : 'bg-yellow-100' }}
                             flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-box text-xs {{ $product->stock_actuel <= 0 ? 'text-red-600' : 'text-yellow-600' }}"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900 truncate max-w-36">{{ $product->name }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold {{ $product->stock_actuel <= 0 ? 'text-red-600' : 'text-yellow-600' }}">
                            {{ $product->stock_actuel }}
                        </span>
                        @if($product->stock_actuel <= 0) <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Rupture</span>
                            @else
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs">Faible</span>
                            @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-gray-400">
                    <i class="fas fa-check-circle text-green-400 text-2xl mb-2 block"></i>
                    <p class="text-sm">Aucun produit en alerte</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Derniers utilisateurs ───────────────────────────── --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900">
                <i class="fas fa-users mr-2 text-blue-500"></i>Derniers Utilisateurs
            </h2>
            <a href="{{ route('admin.users') }}" class="text-xs text-blue-600 hover:underline">Voir tout →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase">Nom</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase">Email</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase">Rôle</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-400 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentUsers as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($user->role === 'admin') bg-red-100 text-red-700
                                @elseif($user->role === 'gestionnaire') bg-purple-100 text-purple-700
                                @else bg-emerald-100 text-emerald-700 @endif">
                                {{ ucfirst($user->role ?? 'user') }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">
                                Actif
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400 text-sm">
                            Aucun utilisateur
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Données JSON pour Chart.js ──────────────────────────── --}}
@php
$ventesLabels = $chartVentes['labels'] ?? [];
$ventesData = $chartVentes['data'] ?? [];
$entreesData = $chartMouvements['entrees'] ?? [];
$sortiesData = $chartMouvements['sorties'] ?? [];
$catLabels = $chartCategories['labels'] ?? [];
$catData = $chartCategories['data'] ?? [];
$topLabels = $chartTopProduits['labels'] ?? [];
$topData = $chartTopProduits['data'] ?? [];
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ventesLabels = @json($ventesLabels ?? []);
        const ventesData = @json($ventesData ?? []);
        const entreesData = @json($entreesData ?? []);
        const sortiesData = @json($sortiesData ?? []);
        const catLabels = @json($catLabels ?? []);
        const catData = @json($catData ?? []);
        const topLabels = @json($topLabels ?? []);
        const topData = @json($topData ?? []);

        const palette = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4', '#f97316', '#84cc16', '#ec4899', '#14b8a6'];

        // ── Graphique 1 : Ventes 7 jours ──
        new Chart(document.getElementById('chartVentes'), {
            type: 'line'
            , data: {
                labels: ventesLabels
                , datasets: [{
                    label: 'Ventes (FCFA)'
                    , data: ventesData
                    , borderColor: '#10b981'
                    , backgroundColor: 'rgba(16,185,129,0.08)'
                    , borderWidth: 2.5
                    , pointBackgroundColor: '#10b981'
                    , pointRadius: 4
                    , fill: true
                    , tension: 0.4
                }]
            }
            , options: {
                responsive: true
                , maintainAspectRatio: false
                , plugins: {
                    legend: {
                        display: false
                    }
                }
                , scales: {
                    y: {
                        beginAtZero: true
                        , ticks: {
                            callback: v => new Intl.NumberFormat('fr-FR').format(v) + ' F'
                            , font: {
                                size: 10
                            }
                        }
                        , grid: {
                            color: 'rgba(0,0,0,0.04)'
                        }
                    }
                    , x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                        , grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // ── Graphique 2 : Mouvements stock 7 jours ──
        new Chart(document.getElementById('chartMouvements'), {
            type: 'bar'
            , data: {
                labels: ventesLabels
                , datasets: [{
                        label: 'Entrées'
                        , data: entreesData
                        , backgroundColor: 'rgba(59,130,246,0.75)'
                        , borderRadius: 4
                    }
                    , {
                        label: 'Sorties'
                        , data: sortiesData
                        , backgroundColor: 'rgba(239,68,68,0.75)'
                        , borderRadius: 4
                    }
                ]
            }
            , options: {
                responsive: true
                , maintainAspectRatio: false
                , plugins: {
                    legend: {
                        position: 'top'
                        , labels: {
                            font: {
                                size: 11
                            }
                            , boxWidth: 12
                            , padding: 10
                        }
                    }
                }
                , scales: {
                    y: {
                        beginAtZero: true
                        , ticks: {
                            font: {
                                size: 10
                            }
                            , stepSize: 1
                        }
                        , grid: {
                            color: 'rgba(0,0,0,0.04)'
                        }
                    }
                    , x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                        , grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // ── Graphique 3 : Donut catégories ──
        new Chart(document.getElementById('chartCategories'), {
            type: 'doughnut'
            , data: {
                labels: catLabels
                , datasets: [{
                    data: catData
                    , backgroundColor: palette.slice(0, catLabels.length)
                    , borderWidth: 2
                    , borderColor: '#fff'
                    , hoverOffset: 6
                }]
            }
            , options: {
                responsive: true
                , maintainAspectRatio: false
                , cutout: '65%'
                , plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Légende personnalisée
        const legendDiv = document.getElementById('legendeCategories');
        if (legendDiv) {
            catLabels.forEach((label, i) => {
                const total = catData.reduce((a, b) => a + b, 0);
                const pct = total > 0 ? Math.round(catData[i] / total * 100) : 0;
                legendDiv.innerHTML += `
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:${palette[i]}"></span>
                        <span class="text-xs text-gray-600 truncate">${label}</span>
                    </div>
                    <span class="text-xs font-semibold text-gray-700 flex-shrink-0">${pct}%</span>
                </div>`;
            });
        }

        // ── Graphique 4 : Top produits ──
        new Chart(document.getElementById('chartTopProduits'), {
            type: 'bar'
            , data: {
                labels: topLabels
                , datasets: [{
                    label: 'Stock actuel'
                    , data: topData
                    , backgroundColor: palette.slice(0, topLabels.length)
                    , borderRadius: 6
                    , borderSkipped: false
                }]
            }
            , options: {
                indexAxis: 'y'
                , responsive: true
                , maintainAspectRatio: false
                , plugins: {
                    legend: {
                        display: false
                    }
                }
                , scales: {
                    x: {
                        beginAtZero: true
                        , ticks: {
                            font: {
                                size: 10
                            }
                        }
                        , grid: {
                            color: 'rgba(0,0,0,0.04)'
                        }
                    }
                    , y: {
                        ticks: {
                            font: {
                                size: 10
                            }
                            , callback: v => v.length > 18 ? v.slice(0, 18) + '…' : v
                        }
                        , grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });

</script>
@endsection
