<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    public function regions()
    {
        return $this->hasMany(Region::class);
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }

    public function demandeurs()
    {
        return $this->hasMany(Demandeur::class);
    }
}

