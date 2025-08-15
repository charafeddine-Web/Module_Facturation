<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'date',
        'total_ht',
        'total_tva',
        'total_ttc',
    ];

    /**
     * Une facture appartient à un client.
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Une facture contient plusieurs lignes.
     */
    public function lignes()
    {
        return $this->hasMany(LigneFacture::class);
    }
}
