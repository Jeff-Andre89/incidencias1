<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Incidencia extends Model
{
    //
    protected $fillable = [
        'fecha_creacion',
        'fecha_finalizacion',
        'numero_incidencia',
        'descripcion',
        'prioridad',
        'estado',
        'latitud',
        'longitud',
        'observaciones',
        'cliente_id',
        'tipoIncidencia_id',
        'tecnico_id',
        'solucion_id',
        'user_id'
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function tipoIncidencia(): BelongsTo
    {
        return $this->belongsTo(TipoIncidencia::class, 'tipoIncidencia_id');
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }

    public function solucion(): BelongsTo
    {
        return $this->belongsTo(Solucion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fotografia(): HasMany
    {
        return $this->hasMany(Fotografia::class);
    }

    public function materiales(): belongsToMany
    {
        return $this->belongsToMany(Material::class, 'incidenca__materials')
            ->withPivot('cantidad','serializado_id')
            ->withTimestamps();
    }

}
