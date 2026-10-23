<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Plat extends Model
{
    use HasFactory;

    // Précise le nom exact de la table dans la base de données
    protected $table = 'plat';

    protected $primaryKey = 'id_plat';
    public $timestamps = false;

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

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        $nomFichier = basename(str_replace('\\', '/', $this->image));
        $dossierImages = public_path('images');
        if (File::exists($dossierImages.DIRECTORY_SEPARATOR.$nomFichier)) {
            return asset('images/'.$nomFichier);
        }

        $nomNormalise = preg_replace('/[^a-z0-9]/', '', Str::lower(pathinfo($nomFichier, PATHINFO_FILENAME)));
        foreach (File::files($dossierImages) as $fichier) {
            $candidatNormalise = preg_replace(
                '/[^a-z0-9]/',
                '',
                Str::lower($fichier->getFilenameWithoutExtension())
            );
            if ($candidatNormalise === $nomNormalise) {
                return asset('images/'.$fichier->getFilename());
            }
        }

        return null;
    }
}