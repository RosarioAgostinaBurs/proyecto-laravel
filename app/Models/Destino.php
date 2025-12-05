<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    public function avion() 
    {
        return $this->belongsTo(Avion::class, 'avion_fk', 'aviones_id');
    }
}
