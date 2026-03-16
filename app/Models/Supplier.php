<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact',
        'telephone',
        'email',
        'adresse',
    ];

    // Relations
    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

    // Méthodes métier
    public function getTotalPurchases()
    {
        return $this->stockEntries()
            ->where('statut', 'valide')
            ->sum('montant_total');
    }

    public function getLastEntryDate()
    {
        return $this->stockEntries()
            ->latest('date_entree')
            ->value('date_entree');
    }

    public function getEntriesCount()
    {
        return $this->stockEntries()->count();
    }

    // Scopes
    public function scopeWithEntriesCount($query)
    {
        return $query->withCount('stockEntries');
    }

    public function scopeHasEntries($query)
    {
        return $query->has('stockEntries');
    }

    public function scopeActive($query)
    {
        return $query->has('stockEntries');
    }
}
