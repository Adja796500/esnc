<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    public function pays()
    {
        return $this->belongsTo(Pays::class);
    }

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class);
    }

    public function membres()
    {
        return $this->hasMany(Membre::class);
    }
}

