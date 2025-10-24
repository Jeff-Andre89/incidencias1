<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    //
    protected $fillable = [
        'nombre',
        'codigo',
        'tipo',
        'stock',
        'unidad',
        'categoria_id'
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function incidencia(): BelongsToMany
    {
        return $this->belongsToMany(Incidencia::class, 'incidenca__materials')
            ->withPivot('cantidad', 'serializado_id')
            ->withTimestamps();
    }

    public function serializado(): HasMany
    {
        return $this->hasMany(Serializado::class);
    }

}
