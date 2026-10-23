<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    //Le nom exacte de la table dans la BDD
    protected $table = 'commentaire';

    protected $primaryKey = 'id_commentaire';
    public $timestamps = false;

    //Les colonnes modifiables de la table
    protected $fillable = [
        'contenu',
        'note',
        'date_commentaire',
        'id_commande'
    ];
}
