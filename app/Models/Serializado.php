<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Serializado extends Model
{
    //
    protected $fillable = [
        'serie',
        'fecha',
        'estado',
        'material_id'
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function incidenciaMaterial(): HasMany
    {
        return $this->hasMany(Incidenca_Material::class);
    }


}
