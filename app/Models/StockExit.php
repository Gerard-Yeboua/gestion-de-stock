<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockExit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_facture',
        'date_sortie',
        'montant_total',
        'type_sortie',
        'statut',
        'notes'
    ];

    protected $casts = [
        'date_sortie' => 'date',
        'montant_total' => 'decimal:2',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(StockExitDetail::class);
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
        $lastExit = self::orderBy('id', 'desc')->first();
        $number = $lastExit ? (int)substr($lastExit->numero_facture, 3) + 1 : 1;
        return 'BS-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
