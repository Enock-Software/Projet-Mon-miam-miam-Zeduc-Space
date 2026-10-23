<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreApplication extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'parametre_application';

    protected $primaryKey = 'id_parametre';
    public $timestamps = false;

    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'cle',
        'valeur',
        'description'
    ];
}