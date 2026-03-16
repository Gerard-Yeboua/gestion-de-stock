<?php

namespace App\Http\Controllers\Caissier;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Stats du jour
        $ventesAujourdhui = Sale::where('cashier_id', $userId)
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $transactionsAujourdhui = Sale::where('cashier_id', $userId)
            ->whereDate('created_at', today())
            ->count();

        // Ticket moyen du jour
        $ticketMoyen = $transactionsAujourdhui > 0
            ? $ventesAujourdhui / $transactionsAujourdhui
            : 0;

        // Produits disponibles
        $produitsDisponibles = Product::where('stock_actuel', '>', 0)->count();

        // Stats semaine
        $ventesSemaine = Sale::where('cashier_id', $userId)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total_amount');

        $transactionsSemaine = Sale::where('cashier_id', $userId)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // Stats mois
        $ventesMois = Sale::where('cashier_id', $userId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $transactionsMois = Sale::where('cashier_id', $userId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // 5 dernières ventes
        $dernieresVentes = Sale::where('cashier_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('caissier.dashboard', compact(
            'ventesAujourdhui',
            'transactionsAujourdhui',
            'ticketMoyen',
            'produitsDisponibles',
            'ventesSemaine',
            'transactionsSemaine',
            'ventesMois',
            'transactionsMois',
            'dernieresVentes'
        ));
    }
}
