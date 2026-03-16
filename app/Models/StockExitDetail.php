<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockExitDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_exit_id',
        'product_id',
        'quantite',
        'prix_unitaire',
        'sous_total',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'sous_total' => 'decimal:2',
    ];

    // Relations
    public function stockExit()
    {
        return $this->belongsTo(StockExit::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Méthodes métier
    public function calculateSousTotal()
    {
        $this->sous_total = $this->quantite * $this->prix_unitaire;
        return $this->sous_total;
    }

    public function getBenefice()
    {
        $prixAchat = $this->product->prix_achat;
        return ($this->prix_unitaire - $prixAchat) * $this->quantite;
    }

    public function getMargeBeneficiaire()
    {
        $prixAchat = $this->product->prix_achat;
        if ($prixAchat == 0) return 0;
        return (($this->prix_unitaire - $prixAchat) / $prixAchat) * 100;
    }

    // Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($detail) {
            $detail->calculateSousTotal();
        });

        static::updating(function ($detail) {
            $detail->calculateSousTotal();
        });
    }
}
