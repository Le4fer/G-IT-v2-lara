<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ConsumibleController; // Asegúrate de importar el controlador
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

// Rutas Seguras de INVACA
Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user-profile', function (Request $request) {
        return response()->json($request->user()->load('sede'));
    });

    // 📦 ENDPOINTS DE INVENTARIO (Consumibles)
    Route::get('/consumibles', [ConsumibleController::class, 'index']);           // Mostrar lo restante
    Route::post('/consumibles', [ConsumibleController::class, 'store']);          // Agregar nuevos (Cat5, RJ45)
    Route::put('/consumibles/{id}/restar', [ConsumibleController::class, 'restarStock']); // Restar existencias

});