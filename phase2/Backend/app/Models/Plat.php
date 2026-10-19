<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'plat';

    protected $primaryKey = 'id_plat';

    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'categorie',
        'image',
        'disponible',
        'plat_du_jour'
    ];
}