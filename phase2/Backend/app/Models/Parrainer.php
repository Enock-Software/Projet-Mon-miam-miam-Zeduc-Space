<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parrainer extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'parrainer';

    // Désactive la gestion automatique des colonnes created_at et updated_at par Laravel
    public $timestamps = false;

    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'id_filleul',
        'id_parrain',
        'date_parrainage',
        'recompense_obtenue'
    ];
}