<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consumible extends Model
{
    protected $table = 'consumibles';

    protected $fillable = [
        'tipo_consumible',
        'modelo_compatibilidad',
        'ubicacion_uso',
        'cantidad_stock',
        'estado_alerta',
        'sede_id',
        'ultima_recarga',
    ];

    // RELACIÓN: El consumible pertenece a una Sede
    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }
}