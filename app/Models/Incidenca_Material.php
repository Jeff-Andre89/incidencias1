<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incidenca_Material extends Model
{
    //
    protected $fillable = [
        'incidencia_id',
        'material_id',
        'serializado_id',
        'cantidad'
    ];

    public function serializado(): BelongsTo
    {
        return $this->belongsTo(Serializado::class);
    }

    public function incidencia(): BelongsTo
    {
        return $this->belongsTo(Incidencia::class);
    }

}
