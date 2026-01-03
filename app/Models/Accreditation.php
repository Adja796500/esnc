<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accreditation extends Model
{
    protected $primaryKey = 'id_accreditation';

    // Aucun champ métier pour l’instant
    protected $fillable = [];

    public function demandes()
    {
        return $this->hasMany(Demande::class, 'id_accreditation');
    }
}
