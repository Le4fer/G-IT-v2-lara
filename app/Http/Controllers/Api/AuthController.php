<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar que envíen los datos requeridos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Buscar al operador por su correo institucional
        $user = User::where('email', $request->email)->first();

        // 3. Validar credenciales y estatus del ciclo de vida humano
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401);
        }

        if ($user->estatus === 'Bloqueado') {
            return response()->json([
                'status' => 'error',
                'message' => 'Este usuario se encuentra bloqueado. Contacte al Administrador (IT).'
            ], 403);
        }

        // 4. Actualizar la última conexión del usuario
        $user->update(['ultima_conexion' => now()]);

        // 5. Crear el token de acceso inyectando los "abilities" según su rol
        $token = $user->createToken('auth_token', [$user->rol])->plainTextToken;

        // 6. Responder con el pase de acceso y los datos clave del perfil
        return response()->json([
            'status' => 'success',
            'message' => 'Autenticación exitosa. ¡Bienvenido a G-IT!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'username' => $user->username,
                'rol' => $user->rol,
                'sede_id' => $user->sede_id,
            ]
        ], 200);
    }
}