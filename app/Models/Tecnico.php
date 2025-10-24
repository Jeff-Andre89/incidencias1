<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    //
    protected $fillable = [
        'nombre',
        'telefono',
        'ci',
        'disponibilidad_id'
    ];

    public function disponibilidad(): BelongsTo
    {
        return $this->belongsTo(Disponibilidad::class);
    }

    public function incidencia(): HasMany
    {
        return $this->hasMany(Incidencia::class);
    }

}
