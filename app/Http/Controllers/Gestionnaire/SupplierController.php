<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,gestionnaire');
    }

    public function index(Request $request)
    {
        $query = Supplier::withCount('stockEntries');

        // Recherche
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('email', 'LIKE', "%{$request->search}%")
                    ->orWhere('telephone', 'LIKE', "%{$request->search}%");
            });
        }

        $suppliers = $query->latest()->paginate(15);

        return view('gestionnaire.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('gestionnaire.suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'nullable|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'adresse' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

        return redirect()->route('gestionnaire.suppliers.index')
            ->with('success', 'Fournisseur créé avec succès.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['stockEntries' => function ($query) {
            $query->with('user')->latest()->limit(10);
        }]);

        $stats = [
            'total_entries' => $supplier->getEntriesCount(),
            'total_purchases' => $supplier->getTotalPurchases(),
            'last_entry_date' => $supplier->getLastEntryDate(),
        ];

        return view('gestionnaire.suppliers.show', compact('supplier', 'stats'));
    }

    public function edit(Supplier $supplier)
    {
        return view('gestionnaire.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'nullable|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'adresse' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('gestionnaire.suppliers.index')
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    public function destroy(Supplier $supplier)
    {
        // Vérifier si le fournisseur a des entrées de stock
        if ($supplier->stockEntries()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer ce fournisseur car il a des entrées de stock associées.');
        }

        $supplier->delete();

        return redirect()->route('gestionnaire.suppliers.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }
}
