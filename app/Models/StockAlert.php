<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type_alerte',
        'message',
        'resolu',
    ];

    protected $casts = [
        'resolu' => 'boolean',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Méthodes métier
    public function resolve()
    {
        $this->resolu = true;
        $this->save();
        return $this;
    }

    public function unresolve()
    {
        $this->resolu = false;
        $this->save();
        return $this;
    }

    // Scopes
    public function scopeUnresolved($query)
    {
        return $query->where('resolu', false);
    }

    public function scopeResolved($query)
    {
        return $query->where('resolu', true);
    }

    public function scopeRupture($query)
    {
        return $query->where('type_alerte', 'rupture');
    }

    public function scopeStockMinimum($query)
    {
        return $query->where('type_alerte', 'stock_minimum');
    }

    public function scopeExpiration($query)
    {
        return $query->where('type_alerte', 'expiration');
    }

    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }

    // Accesseurs
    public function getTypeAlerteLabelAttribute()
    {
        $labels = [
            'rupture' => 'Rupture de stock',
            'stock_minimum' => 'Stock minimum atteint',
            'expiration' => 'Expiration proche',
        ];

        return $labels[$this->type_alerte] ?? $this->type_alerte;
    }

    public function getSeverityAttribute()
    {
        $severity = [
            'rupture' => 'danger',
            'stock_minimum' => 'warning',
            'expiration' => 'info',
        ];

        return $severity[$this->type_alerte] ?? 'secondary';
    }
}
