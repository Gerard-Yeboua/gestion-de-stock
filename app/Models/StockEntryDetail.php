<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockEntryDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_entry_id',
        'product_id',
        'quantite',
        'prix_unitaire',
        'sous_total',
        'date_expiration',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'sous_total' => 'decimal:2',
        'date_expiration' => 'date',
    ];

    // Relations
    public function stockEntry()
    {
        return $this->belongsTo(StockEntry::class);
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

    public function isExpiringSoon($days = 30)
    {
        if (!$this->date_expiration) {
            return false;
        }
        return $this->date_expiration->lte(now()->addDays($days));
    }

    public function isExpired()
    {
        if (!$this->date_expiration) {
            return false;
        }
        return $this->date_expiration->lt(now());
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
