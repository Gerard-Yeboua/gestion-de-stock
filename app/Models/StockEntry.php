<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'user_id',
        'numero_bon',
        'date_entree',
        'montant_total',
        'statut',
        'notes'
    ];

    protected $casts = [
        'date_entree' => 'date',
        'montant_total' => 'decimal:2',
    ];

    // Relations
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(StockEntryDetail::class);
    }

    // Méthodes métier
    public function calculateTotal()
    {
        $this->montant_total = $this->details()->sum('sous_total');
        $this->save();
        return $this->montant_total;
    }

    public static function generateNumero()
    {
        $lastEntry = self::orderBy('id', 'desc')->first();
        $number = $lastEntry ? (int)substr($lastEntry->numero_bon, 3) + 1 : 1;
        return 'BE-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
