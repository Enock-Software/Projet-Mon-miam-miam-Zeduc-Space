<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;
   
    protected $table = 'offre';

    protected $primaryKey = 'id_offre';
    public $timestamps = false;
    // Les colonnes modifiables de la table plat
    protected $fillable = [
        'titre',
        'description',
        'affiche',
        'type',
        'date_debut',
        'date_fin',
        'points_a_gagner'
    ];
}