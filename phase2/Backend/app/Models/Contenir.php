<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenir extends Model
{
    use HasFactory;

    //Le nom exacte de la table dans la BDD
    protected $table = 'contenir';
    public $timestamps = false;

    //Les colonnes modifiables de la table
    protected $fillable = [
        'id_plat',
        'quantite',
        'prix_unitaire'
    ];
}
