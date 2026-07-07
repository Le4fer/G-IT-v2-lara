<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoTecnologico extends Model
{
    protected $table = 'equipos_tecnologicos';

    protected $fillable = [
        'nomenclature',
        'tipo_equipo',
        'marca',
        'modelo',
        'serial_fabricante',   //Nuevo
        'usuario_asignado',    //Nuevo
        'procesador',          //Nuevo
        'ram',                 //Nuevo
        'almacenamiento',      //Nuevo
        'direccion_ip',        //Nuevo
        'direccion_mac',       //Nuevo
        'estado',
        'sede_id',
        'fecha_ingreso',
        'observaciones',
    ];

    // RELACIÓN: El equipo pertenece a una Sede
    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }
}