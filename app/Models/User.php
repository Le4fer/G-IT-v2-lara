<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Asegura la compatibilidad con tokens de API

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Campos que permitiremos cargar de forma masiva
    protected $fillable = [
        'username',
        'email',
        'password',
        'rol',
        'estatus',
        'sede_id',
        'ultima_conexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // Encripta automáticamente usando bcrypt al guardar
            'ultima_conexion' => 'datetime',
        ];
    }

    // RELACIÓN: Un usuario pertenece a una Sede
    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }
}