<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accreditation extends Model
{
    protected $fillable = [
    'nom', 'prenom', 'sexe', 'type_document', 'numero_document', 'date_delivrance',
    'pays_origine', 'profession', 'telephone', 'autre_telephone', 'email', 'site_web',
    'carte_presse', 'reference_carte', 'date_delivrance_carte',
    'type_media', 'autre_media', 'titre_organe', 'periodicite', 'pays_organe',
    'province', 'ville_organe', 'telephone_organe', 'code_postal', 'email_organe', 'site_web_organe',
    'photo', 'document_identite', 'carte_document'
];

}

