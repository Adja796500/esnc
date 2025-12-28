<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    public function demandeur()
    {
        return $this->belongsTo(Demandeur::class);
    }
}

