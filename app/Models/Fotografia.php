<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fotografia extends Model
{
    //

    protected $fillable = [
        'nombre',
        'ruta',
        'incidencia_id'
    ];

    public function fotografia(): BelongsTo
    {
        return $this->belongsTo(Incidencia::class);
    }

}
