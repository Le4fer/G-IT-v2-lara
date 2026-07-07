<?php

namespace Database\Seeders;

use App\Models\EquipoTecnologico;
use Illuminate\Database\Seeder;

class EquipoTecnologicoSeeder extends Seeder
{
    public function run(): void
    {
        // PC de Escritorio - Sede Principal asignada a ti
        EquipoTecnologico::create([
            'nomenclature' => 'INV-SAMAN-DESK-01',
            'tipo_equipo' => 'PC de Escritorio',
            'marca' => 'HP',
            'modelo' => 'ProDesk 400 G6',
            'serial_fabricante' => 'BRG12345XYZ',
            'usuario_asignado' => 'Deimer Palma', //
            'procesador' => 'Intel Core i5-10500',
            'ram' => '16GB DDR4',
            'almacenamiento' => '512GB NVMe SSD',
            'direccion_ip' => '192.168.10.45', //
            'direccion_mac' => 'A1:B2:C3:D4:E5:F6', //
            'estado' => 'Operativo',
            'sede_id' => 1, // Torre Samán
            'fecha_ingreso' => '2025-01-15',
            'observaciones' => 'Equipo de la estación central de soporte.'
        ]);

        // Laptop - Sede El Hatillo (Basada en tu lista original)
        EquipoTecnologico::create([
            'nomenclature' => 'INV-HATILLO-LAP-15011',
            'tipo_equipo' => 'Laptop',
            'marca' => 'Lenovo',
            'modelo' => 'ThinkPad L14',
            'serial_fabricante' => 'SR124-LENOVO',
            'usuario_asignado' => 'No Asignado', //
            'procesador' => 'AMD Ryzen 5 5625U',
            'ram' => '8GB DDR4',
            'almacenamiento' => '256GB SSD',
            'direccion_ip' => 'Dinámica/DHCP', //
            'direccion_mac' => 'N/A', //
            'estado' => 'Operativo',
            'sede_id' => 3, // C.C. El Hatillo
            'fecha_ingreso' => '2021-08-10',
            'observaciones' => 'Asignada temporalmente a la gerencia local.'
        ]);
    }
}