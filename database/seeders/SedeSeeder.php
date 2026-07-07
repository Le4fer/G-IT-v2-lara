<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sede;

class SedeSeeder extends Seeder
{
    public function run(): void
    {
        // Crear sedes de ejemplo
        Sede::create([
            'nombre_sede' => 'Torre Samán (Principal)',
            'ubicacion' => 'Av. Venezuela, El Rosal, Caracas',
        ]);

        Sede::create([
            'nombre_sede' => 'C.C. Tolon',
            'ubicacion' => 'Las Mercedes, Caracas',
        ]);

        Sede::create([
            'nombre_sede' => 'C.C. El Hatillo',
            'ubicacion' => 'El Hatillo, Miranda',
        ]);

        Sede::create([
            'nombre_sede' => 'C.C. Llano Mall',
            'ubicacion' => 'Acarigua, Portuguesa',
        ]);
    }
}