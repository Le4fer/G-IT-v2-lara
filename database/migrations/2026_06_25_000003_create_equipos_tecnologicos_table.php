<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos_tecnologicos', function (Blueprint $table) {
            $table->id();
            $table->string('nomenclature', 50)->unique(); // Código de activo único
            $table->string('tipo_equipo', 50);             // Laptop, Desktop, Servidor, etc.
            $table->string('marca', 50);
            $table->string('modelo', 50);
            $table->string('serial_fabricante', 100)->unique();
            
            // 👤 CONTROL DE ASIGNACIÓN (Prioridad)
            $table->string('usuario_asignado', 100)->nullable()->default('No Asignado'); // Usuario actual asignado al equipo

            // ⚙️ ESPECIFICACIONES TÉCNICAS (Prioridad para PC/Laptops)
            $table->string('procesador', 100)->nullable();
            $table->string('ram', 50)->nullable();
            $table->string('almacenamiento', 100)->nullable();

            // 🌐 RED Y CONECTIVIDAD (Basado en tu módulo original)
            $table->string('direccion_ip', 45)->nullable()->default('Dinámica/DHCP'); //
            $table->string('direccion_mac', 17)->nullable()->default('N/A'); //

            // Ciclo de vida controlado por el SuperAdmin
            $table->enum('estado', ['Operativo', 'En Mantenimiento', 'Inoperativo', 'Desincorporado'])->default('Operativo');
            
            // Relación con la sede física actual
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('restrict')->onUpdate('cascade');
            
            $table->date('fecha_ingreso');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos_tecnologicos');
    }
};