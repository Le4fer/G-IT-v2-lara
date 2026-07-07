<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sedes', function (Blueprint $table) {
            $table->id(); // BigInt AutoIncrement Primary Key
            $table->string('nombre_sede', 100)->unique(); // Torre Samán, Tolón, etc.
            $table->string('ubicacion', 255);
            $table->timestamps(); // Crea las columnas cread_at y updated_at automáticamente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sedes');
    }
};
