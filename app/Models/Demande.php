<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $primaryKey = 'id_demande';

    protected $fillable = [
        'type_demande',
        'statut',
        'id_demandeur',
        'id_accreditation',
        'id_utilisateur',
        'id_groupe',
        'id_plateauOff',
        'id_colloque',
        'id_locationStand',
    ];

    public function demandeur()
    {
        return $this->belongsTo(Demandeur::class, 'id_demandeur');
    }

    public function accreditation()
    {
        return $this->belongsTo(Accreditation::class, 'id_accreditation');
    }
}
