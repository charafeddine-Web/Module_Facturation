<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LigneFacture extends Model
{
    use HasFactory;

    protected $fillable = [
        'facture_id',
        'description',
        'quantite',
        'prix_unitaire_ht',
        'taux_tva',
    ];

    /**
     * Une ligne appartient à une facture.
     */
    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }
}
