<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    // On précise le nom exacte de la table
    protected $table = 'utilisateur'; 

    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false; // Désactive la gestion automatique des timestamps
    // Les champs que l'on a le droit de remplir massivement (protection contre les failles de mass-assignment)
    protected $fillable = [
        'nom', 
        'email', 
        'mot_de_passe',
        'telephone',
        'role',
        'statut_compte',
        'date_inscription',
        'localisation',
        'points_fidelite',
        'code_parrainage'
        // On ajoute les autres colonnes importantes de la table utilisateur (rôle, téléphone, etc.)
    ];

    // Pour les champs masqués (comme le mot de passe dans les tableaux ou JSON)
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    // Définition des relations (par exemple, un utilisateur a plusieurs commandes)
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'utilisateur_id');
    }
}