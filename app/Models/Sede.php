<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sede extends Model
{
    // Laravel asume que la tabla es el plural, pero la forzamos por si acaso
    protected $table = 'sedes';

    protected $fillable = [
        'nombre_sede',
        'ubicacion',
    ];

    // Una Sede tiene muchos Usuarios
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'sede_id');
    }

    // Una Sede tiene muchos Equipos
    public function equipos(): HasMany
    {
        return $this->hasMany(EquipoTecnologico::class, 'sede_id');
    }

    // Una Sede tiene muchos Consumibles
    public function consumibles(): HasMany
    {
        return $this->hasMany(Consumible::class, 'sede_id');
    }
}