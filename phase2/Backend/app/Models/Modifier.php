<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modifier extends Model
{
    use HasFactory;

    //Le nom exacte de la table dans la BDD
    protected $table = 'modifier';
    public $timestamps = false;

    //Les colonnes modifiables de la table
    protected $fillable = [
        'id_parametre',
        'date_modification'
    ];
}
