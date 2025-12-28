<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }
}

