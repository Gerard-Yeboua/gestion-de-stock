<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'code_barre',
        'description',
        'prix_achat',
        'prix_vente',
        'stock_actuel',
        'stock_minimum',
        'unite',
        'image'
    ];

    protected $casts = [
        'prix_achat'    => 'decimal:2',
        'prix_vente'    => 'decimal:2',
        'stock_actuel'  => 'integer',
        'stock_minimum' => 'integer',
    ];

    // ── Relations ────────────────────────────────────────────
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockEntryDetails()
    {
        return $this->hasMany(StockEntryDetail::class);
    }

    public function stockExitDetails()
    {
        return $this->hasMany(StockExitDetail::class);
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // ── Méthodes métier ──────────────────────────────────────
    public function isInAlert(): bool
    {
        return $this->stock_actuel <= $this->stock_minimum;
    }

    public function updateStock(int $quantite, string $type = 'entree'): self
    {
        $ancienStock = $this->stock_actuel;

        if ($type === 'entree') {
            $this->stock_actuel += $quantite;
        } else {
            $this->stock_actuel -= $quantite;
        }

        $this->save();

        StockMovement::create([
            'product_id'         => $this->id,
            'user_id'            => auth()->id(),
            'type_mouvement'     => $type,
            'quantite_avant'     => $ancienStock,
            'quantite_apres'     => $this->stock_actuel,
            'quantite_mouvement' => $quantite,
        ]);

        return $this;
    }

    public function checkAndCreateAlert(): void
    {
        if ($this->isInAlert()) {
            StockAlert::create([
                'product_id'  => $this->id,
                'type_alerte' => $this->stock_actuel == 0 ? 'rupture' : 'stock_minimum',
                'message'     => "Le produit {$this->name} a atteint le seuil critique. Stock actuel: {$this->stock_actuel}",
                'resolu'      => false,
            ]);
        }
    }
}
