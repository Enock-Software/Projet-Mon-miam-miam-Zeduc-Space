<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'paiement';

    protected $primaryKey = 'id_paiement';
    public $timestamps = false;
    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'montant',
        'mode_paiement',
        'statut',
        'date_paiement',
        'reference',
        'id_commande'
    ];
}