<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\StockAlert;
use App\Services\AlertService;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    protected $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->middleware('auth');
        $this->middleware('role:admin,gestionnaire');
        $this->alertService = $alertService;
    }

    public function index(Request $request)
    {
        $query = StockAlert::with('product.category');

        // Filtrage par type
        if ($request->filled('type')) {
            $query->where('type_alerte', $request->type);
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            if ($request->status === 'resolved') {
                $query->resolved();
            } else {
                $query->unresolved();
            }
        } else {
            // Par défaut, afficher les alertes non résolues
            $query->unresolved();
        }

        $alerts = $query->latest()->paginate(20);

        $stats = [
            'total_unresolved' => StockAlert::unresolved()->count(),
            'rupture_count' => StockAlert::unresolved()->rupture()->count(),
            'minimum_count' => StockAlert::unresolved()->stockMinimum()->count(),
        ];

        return view('gestionnaire.stock-alerts.index', compact('alerts', 'stats'));
    }

    public function resolve(StockAlert $stockAlert)
    {
        $this->alertService->resolveAlert($stockAlert);

        return back()->with('success', 'Alerte marquée comme résolue.');
    }

    public function resolveAll()
    {
        $alerts = StockAlert::unresolved()->get();

        foreach ($alerts as $alert) {
            $alert->resolve();
        }

        return back()->with('success', count($alerts) . ' alerte(s) marquée(s) comme résolue(s).');
    }

    public function checkAll()
    {
        $alerts = $this->alertService->checkAllProducts();

        return back()->with('success', count($alerts) . ' nouvelle(s) alerte(s) créée(s).');
    }
}
