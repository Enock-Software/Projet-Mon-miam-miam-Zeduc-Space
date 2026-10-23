<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointFidelite extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'point_fidelite';

    protected $primaryKey = 'id_point';
    public $timestamps = false;

    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'nombre_points',
        'date_obtention',
        'date_expiration',
        'source',
        'utilise',
        'id_utilisateur',
        'id_commande'
    ];
}