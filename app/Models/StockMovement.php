<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type_mouvement',
        'quantite_avant',
        'quantite_apres',
        'quantite_mouvement',
        'reference',
        'motif',
    ];

    protected $casts = [
        'quantite_avant' => 'integer',
        'quantite_apres' => 'integer',
        'quantite_mouvement' => 'integer',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeEntrees($query)
    {
        return $query->where('type_mouvement', 'entree');
    }

    public function scopeSorties($query)
    {
        return $query->where('type_mouvement', 'sortie');
    }

    public function scopeAjustements($query)
    {
        return $query->where('type_mouvement', 'ajustement');
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeDateRange($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    // Accesseurs
    public function getTypeMouvementLabelAttribute()
    {
        $labels = [
            'entree' => 'Entrée',
            'sortie' => 'Sortie',
            'ajustement' => 'Ajustement',
        ];

        return $labels[$this->type_mouvement] ?? $this->type_mouvement;
    }

    public function getTypeMouvementBadgeAttribute()
    {
        $badges = [
            'entree' => 'success',
            'sortie' => 'danger',
            'ajustement' => 'info',
        ];

        return $badges[$this->type_mouvement] ?? 'secondary';
    }
}
