<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demandeur extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_demandeur';

    protected $fillable = [
        'nom', 'prenom', 'sexe', 'email', 'telephone', 'autre_telephone',
        'rythme_musical', 'genre_musical', 'motivation', 'pseudonyme',
        'a_participe_plateaux_off', 'a_participe_animation_plateaux_off', 'a_participe_competition',
        'ville_comune', 'site_web', 'statut_professionnel', 'grade', 'institution_rattachement',
        'edition_animee', 'activite_animee', 'lien_video_prestation',
        'numero_carte_bbda', 'date_delivrance_carte_bbda',
        'nombre_spectacle', 'nombre_spectacle_live', 'type_document', 'annee_participation_plateau_off', 'secteur_activite',
        'date_delivrance_carte_presse', 'a_carte_presse', 'reference_carte_presse', 'titre_organe_presse', 'periodicite',
        'code_postal', 'nombre_album_marche', 'id_pays',
        'profession', 'photo', 'document_identite', 'carte_document'
    ];
}
