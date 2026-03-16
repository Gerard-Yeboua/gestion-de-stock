<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        // ── Stats principales ──────────────────────────────────
        $totalUsers = User::count();
        $totalProducts = \App\Models\Product::count();
        $lowStock = \App\Models\Product::where('stock_actuel', '>', 0)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum')
            ->count();
        $stockValue = \App\Models\Product::sum(\DB::raw('stock_actuel * prix_achat'));

        // ── Derniers utilisateurs ──────────────────────────────
        $recentUsers = User::latest()->take(5)->get();

        // ── Produits en alerte ─────────────────────────────────
        $lowStockProducts = \App\Models\Product::select('id', 'name', 'stock_actuel', 'stock_minimum')
            ->where(function ($q) {
                $q->where('stock_actuel', '<=', 0)
                    ->orWhereColumn('stock_actuel', '<=', 'stock_minimum');
            })
            ->orderBy('stock_actuel')
            ->take(5)
            ->get();

        // ── Activités récentes (mouvements stock) ──────────────
        $recentActivities = \App\Models\StockMovement::select('id', 'product_id', 'user_id', 'type_mouvement', 'quantite_mouvement', 'created_at')
            ->with(['product:id,name', 'user:id,name'])
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($mv) {
                return [
                    'icon' => $mv->type_mouvement === 'entree' ? 'arrow-down' : ($mv->type_mouvement === 'sortie' ? 'arrow-up' : 'exchange-alt'),
                    'title' => ucfirst($mv->type_mouvement) . ' — ' . ($mv->product->name ?? '—'),
                    'description' => 'Par ' . ($mv->user->name ?? '—') . ' · Qté : ' . $mv->quantite_mouvement,
                    'time' => $mv->created_at->diffForHumans(),
                ];
            });

        // ── Graphique 1 : Ventes 7 jours ─────────────────────────
        $ventesLabels = [];
        $ventesData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();
            $ventesLabels[] = $date->format('d/m');

            // Total des ventes du jour
            $ventesData[] = (float) \App\Models\Sale::whereDate('created_at', $dateStr)->sum('total_amount');
        }

        $chartVentes = ['labels' => $ventesLabels, 'data' => $ventesData];

        // ── Graphique 2 : Mouvements stock 7 jours ──────────────
        $entreesData = [];
        $sortiesData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();

            $entreesData[] = (int) \App\Models\StockMovement::whereDate('created_at', $dateStr)
                ->where('type_mouvement', 'entree')
                ->sum('quantite_mouvement');

            $sortiesData[] = (int) \App\Models\StockMovement::whereDate('created_at', $dateStr)
                ->where('type_mouvement', 'sortie')
                ->sum('quantite_mouvement');
        }

        $chartMouvements = [
            'labels' => $ventesLabels,
            'entrees' => $entreesData,
            'sorties' => $sortiesData,
        ];

        // ── Graphique 3 : Valeur stock par catégorie (donut) ───
        $catLabels = [];
        $catData = [];

        $categories = \App\Models\Category::all();

        foreach ($categories as $cat) {
            $valeur = (int) \App\Models\Product::where('category_id', $cat->id)
                ->sum(\DB::raw('stock_actuel * prix_achat'));
            if ($valeur > 0) {
                $catLabels[] = $cat->name;
                $catData[] = $valeur;
            }
        }

        $chartCategories = ['labels' => $catLabels, 'data' => $catData];

        // ── Graphique 4 : Top 5 produits par stock actuel ─────
        $topProduits = \App\Models\Product::select('name', 'stock_actuel')
            ->where('stock_actuel', '>', 0)
            ->orderByDesc('stock_actuel')
            ->take(5)
            ->get();

        $chartTopProduits = [
            'labels' => $topProduits->pluck('name')->toArray(),
            'data' => $topProduits->pluck('stock_actuel')->toArray(),
        ];

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'lowStock',
            'stockValue',
            'recentUsers',
            'recentActivities',
            'lowStockProducts',
            'chartVentes',
            'chartMouvements',
            'chartCategories',
            'chartTopProduits'
        ));
    }

    /**
     * Liste des utilisateurs
     */
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Créer un utilisateur
     */
    public function createUser()
    {
        return view('admin.users-create');
    }

    /**
     * Enregistrer un utilisateur
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
            'role' => ['required', 'in:admin,gestionnaire,caissier'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Modifier un utilisateur
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users-edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $id],
            'role' => ['required', 'in:admin,gestionnaire,caissier'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'Utilisateur modifié avec succès !');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        // Ne pas supprimer son propre compte
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Utilisateur supprimé avec succès !');
    }

    /**
     * Rapports
     */
    public function reports()
    {
        return view('admin.reports');
    }

    /**
     * Paramètres
     */
    public function settings()
    {
        return view('admin.settings');
    }
}
