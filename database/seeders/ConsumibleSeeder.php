<?php

namespace Database\Seeders;

use App\Models\Consumible;
use Illuminate\Database\Seeder;

class ConsumibleSeeder extends Seeder
{
    public function run(): void
    {
        Consumible::create([
            'tipo_consumible' => 'Toner y Cartuchos',
            'modelo_compatibilidad' => 'E8S 5/S 700',
            'ubicacion_uso' => 'Depósito Central',
            'cantidad_stock' => 12,
            'estado_alerta' => 'Ok',
            'sede_id' => 1, // Torre Samán
            'ultima_recarga' => '-'
        ]);

        Consumible::create([
            'tipo_consumible' => 'Toner y Cartuchos',
            'modelo_compatibilidad' => 'E6S 5/S 600',
            'ubicacion_uso' => 'Estante de Sistemas',
            'cantidad_stock' => 2,
            'estado_alerta' => 'Bajo',
            'sede_id' => 2, // C.C. Tolón
            'ultima_recarga' => '17/06/2023'
        ]);

        Consumible::create([
            'tipo_consumible' => 'Cinta de Impresora',
            'modelo_compatibilidad' => 'Llano Mall Ribbon',
            'ubicacion_uso' => 'Almacén TI',
            'cantidad_stock' => 1,
            'estado_alerta' => 'Crítico',
            'sede_id' => 4, // C.C. Llano Mall
            'ultima_recarga' => '13/01/2023'
        ]);
    }
}
