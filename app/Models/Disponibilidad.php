<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Disponibilidad extends Model
{
    //
    protected $fillable = ['nombre'];

    public function tecnico(): HasMany
    {
        return $this->hasMany(Tecnico::class);
    }
}
