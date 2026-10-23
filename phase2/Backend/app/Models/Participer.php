<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participer extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'participer';
    public $timestamps = false;

    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'id_offre',
        'date_participation',
        'points_gagnes',
    ];
}