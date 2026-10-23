<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsentementCookie extends Model
{
    use HasFactory;

    //Le nom exacte de la table dans la BDD
    protected $table = 'consentement_cookie';

    protected $primaryKey = 'id_consentement';
    public $timestamps = false;

    //Les colonnes modifiables de la table
    protected $fillable = [
        'accepte',
        'date_consentement',
        'id_utilisateur'
    ];
}