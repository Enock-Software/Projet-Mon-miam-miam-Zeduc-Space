<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    //Le nom exacte de la table dans la BDD
    protected $table = 'commande';
    protected $primaryKey = 'id_commande';
    public $timestamps = false; // Utilise date_commande de la BDD

    //Les colonnes modifiables de la table
    protected $fillable = [
        'date_commande',
        'montant_total',
        'reduction',
        'points_accumules',
        'points_utilises',
        'statut',
        'mode_service',
        'heure_arrivee',
        'adresse_livraison',
        'id_utilisateur',
        'id_validateur',
        'date_validation'
    ];

    public function paiement(){
<<<<<<< HEAD
        return $this->hasOne(Paiement::class, 'id_commande', 'id_commande');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function plats()
    {
        return $this->belongsToMany(Plat::class, 'contenir', 'id_commande', 'id_plat')
            ->withPivot('quantite', 'prix_unitaire');
=======
        return $this->hasMany(Paiement::class, 'id_commande', 'id_commande');
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }
}
