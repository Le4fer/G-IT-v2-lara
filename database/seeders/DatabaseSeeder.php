<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // El orden importa para respetar las llaves foráneas
        $this->call([
            SedeSeeder::class, // Primero se crean las sedes
            UserSeeder::class, // Luego los usuarios, que dependen de las sedes
            EquipoTecnologicoSeeder::class, // Después los equipos tecnológicos, que dependen de las sedes
            ConsumibleSeeder::class, // Finalmente los consumibles, que también dependen de las sedes
        ]);
    }
}