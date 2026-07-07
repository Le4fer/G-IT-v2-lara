<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumibles', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_consumible', 100);       // Toner, Cables, etc.
            $table->string('modelo_compatibilidad', 100);  // E8S 5/S 700, etc.
            $table->string('ubicacion_uso', 100)->default('Depósito');
            $table->integer('cantidad_stock')->default(0);
            // Colocar columna de descripción opcional para detalles adicionales, mas que todo para las bobinas de clableado para colocar el largo de la bobina, por ejemplo: "Bobina de 305 metros"
            
            // Gestión automática de alertas en base al stock
            $table->enum('estado_alerta', ['Ok', 'Bajo', 'Crítico'])->default('Ok');
            
            // Sede dueña de este inventario específico
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('restrict')->onUpdate('cascade');
            
            $table->string('ultima_recarga', 50)->default('-');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumibles');
    }
};