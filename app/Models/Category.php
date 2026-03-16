<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // Relations
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Méthodes métier
    public function getProductsCount()
    {
        return $this->products()->count();
    }

    public function getTotalStockValue()
    {
        return $this->products()
            ->selectRaw('SUM(stock_actuel * prix_achat) as total')
            ->value('total') ?? 0;
    }

    // Scopes
    public function scopeWithProductsCount($query)
    {
        return $query->withCount('products');
    }

    public function scopeHasProducts($query)
    {
        return $query->has('products');
    }
}
