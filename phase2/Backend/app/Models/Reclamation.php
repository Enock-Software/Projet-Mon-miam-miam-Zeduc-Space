<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'reclamation';

    protected $primaryKey = 'id_reclamation';
    public $timestamps = false;
    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'objet',
        'description',
        'date_reclamation',
        'statut',
        'id_utilisateur',
        'id_commande',
        'id_employe',
        'reponse',
        'date_reponse',
        'id_arbitre',
        'decision',
        'date_decision'
    ];
}