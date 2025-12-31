<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    public function demandeur()
    {
        return $this->belongsTo(Demandeur::class);
    }
}

