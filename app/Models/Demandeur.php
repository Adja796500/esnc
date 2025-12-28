<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demandeur extends Model
{
    public function pays()
    {
        return $this->belongsTo(Pays::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }
}

