<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Súper Administrador de IT (Acceso Global)
        User::create([
            'username' => 'ITAdmin',
            'email' => 'admin@invaca.com',
            'password' => Hash::make('Caracas2026++'), // Encriptación segura para tu login
            'rol' => 'SuperAdmin',
            'estatus' => 'Activo',
            'sede_id' => 1 // Torre Samán
        ]);

        // Administrador Local (Acceso limitado a sucursal)
        User::create([  //Tolon creo
            'username' => 'Tolon',
            'email' => 'cctolon@invaca.com',
            'password' => Hash::make('CClocal2026++'), // Encriptación segura para tu login
            'rol' => 'AdminLocal',
            'estatus' => 'Activo',
            'sede_id' => 2 // C.C. Tolón
        ]);

        // Administrador Local (Acceso limitado a sucursal)
        User::create([  //Hatillo
            'username' => 'Hatillo',
            'email' => 'cchatillo@invaca.com',
            'password' => Hash::make('CClocal2026++'), // Encriptación segura para tu login
            'rol' => 'AdminLocal',
            'estatus' => 'Activo',
            'sede_id' => 3 // C.C. Hatillo
        ]);

        // Administrador Local (Acceso limitado a sucursal)
        User::create([  //Llano Mall
            'username' => 'LlanoMall',
            'email' => 'ccllanomall@invaca.com',
            'password' => Hash::make('CClocal2026++'), // Encriptación segura para tu login
            'rol' => 'AdminLocal',
            'estatus' => 'Activo',
            'sede_id' => 4 // C.C. Llano Mall
        ]);
    }
}
