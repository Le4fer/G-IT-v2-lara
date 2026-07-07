<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consumible;
use Illuminate\Http\Request;

class ConsumibleController extends Controller
{
    /**
     * 1. MOSTRAR LO RESTANTE (Listar existencias)
     * Aplica la protección perimetral: SuperAdmin ve todo, AdminLocal solo su sede.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->tokenCan('SuperAdmin')) {
            // El Súper Admin audita el stock de todas las sedes
            $consumibles = Consumible::with('sede')->get();
        } else {
            // El Admin Local solo puede ver lo que queda en su propia sede
            $consumibles = Consumible::where('sede_id', $user->sede_id)->with('sede')->get();
        }

        return response()->json([
            'status' => 'success',
            'data' => $consumibles
        ], 200);
    }

    /**
     * 2. AGREGAR NUEVOS CONSUMIBLES
     * Permite registrar las bobinas de Cat5, cajas de RJ45, etc.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'tipo_consumible' => 'required|string|max:100', // Ej: "Bobina Cat5", "Caja RJ45"
            'modelo_compatibilidad' => 'required|string|max:100', // Ej: "Cat5e UTP", "RJ45 Cat6"
            'cantidad_stock' => 'required|integer|min:0', // No se permiten cantidades negativas
            'sede_id' => 'required|exists:sedes,id' // Validar que la sede exista en la tabla de sedes
        ]);

        // Seguridad: Un AdminLocal no puede inyectar consumibles en una sede que no sea la suya
        if (!$user->tokenCan('SuperAdmin') && $user->sede_id != $request->sede_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'No tienes autorización para alterar el inventario de otra sede.'
            ], 403);
        }

        // Determinar el estado de alerta inicial según la cantidad
        $alerta = 'Ok';
        if ($request->cantidad_stock <= 2) $alerta = 'Crítico';
        elseif ($request->cantidad_stock <= 5) $alerta = 'Bajo';

        $consumible = Consumible::create([
            'tipo_consumible' => $request->tipo_consumible,
            'modelo_compatibilidad' => $request->modelo_compatibilidad,
            'cantidad_stock' => $request->cantidad_stock,
            'estado_alerta' => $alerta,
            'sede_id' => $request->sede_id,
            'ubicacion_uso' => $request->input('ubicacion_uso', 'Depósito'),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Consumible registrado exitosamente.',
            'data' => $consumible
        ], 201);
    }

    /**
     * 3. RESTAR LA CANTIDAD DE CONSUMIBLES (Despacho / Consumo)
     * Descuenta del stock actual y recalcula las alertas críticas en tiempo real.
     */
    public function restarStock(Request $request, $id)
    {
        $user = $request->user();
        
        $request->validate([
            'cantidad_a_restar' => 'required|integer|min:1'
        ]);

        $consumible = Consumible::findOrFail($id);

        // Seguridad de Sede
        if (!$user->tokenCan('SuperAdmin') && $user->sede_id != $consumible->sede_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'No puedes despachar insumos de una sede ajena.'
            ], 403);
        }

        // Validar que no se intente restar más de lo que hay disponible
        if ($consumible->cantidad_stock < $request->cantidad_a_restar) {
            return response()->json([
                'status' => 'error',
                'message' => "Stock insuficiente. Solo quedan {$consumible->cantidad_stock} unidades disponibles."
            ], 400);
        }

        // Restar el stock
        $nuevoStock = $consumible->cantidad_stock - $request->cantidad_a_restar;
        
        // Recalcular dinámicamente el semáforo de alertas
        $nuevaAlerta = 'Ok';
        if ($nuevoStock <= 2) $nuevaAlerta = 'Crítico';
        elseif ($nuevoStock <= 5) $nuevaAlerta = 'Bajo';

        // Actualizar registro
        $consumible->update([
            'cantidad_stock' => $nuevoStock,
            'estado_alerta' => $nuevaAlerta,
            'ultima_recarga' => now()->format('d/m/Y') // Marca cuándo se movió el stock
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Stock actualizado. Se restaron {$request->cantidad_a_restar} unidades.",
            'stock_restante' => $nuevoStock,
            'estado_alerta' => $nuevaAlerta,
            'data' => $consumible
        ], 200);
    }
}