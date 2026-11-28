<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'correo' => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Ingresa un correo y una contraseña válidos.',
            ], 422);
        }

        $correo = mb_strtolower(trim((string) $request->input('correo')));
        $contrasena = (string) $request->input('contrasena');
        $usuario = DB::table('usuario')->where('correo', $correo)->first();

        if (!$usuario) {
            return response()->json(['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos.'], 401);
        }

        $guardada = (string) $usuario->contrasena;
        $esHash = str_starts_with($guardada, '$2y$')
            || str_starts_with($guardada, '$argon2i$')
            || str_starts_with($guardada, '$argon2id$');
        $valida = $esHash
            ? Hash::check($contrasena, $guardada)
            : hash_equals($guardada, $contrasena);

        if (!$valida) {
            return response()->json(['ok' => false, 'mensaje' => 'Correo o contraseña incorrectos.'], 401);
        }

        if (!$esHash) {
            DB::table('usuario')
                ->where('id_documento', $usuario->id_documento)
                ->update(['contrasena' => Hash::make($contrasena)]);
        }

        $datosUsuario = [
            'id' => (int) $usuario->id_documento,
            'name' => trim($usuario->nombre . ' ' . ($usuario->apellido ?? '')),
            'email' => $usuario->correo,
            'role' => $usuario->rol,
        ];

        $request->session()->regenerate();
        $request->session()->put('usuario', $datosUsuario);

        return response()->json([
            'ok' => true,
            'mensaje' => 'Inicio de sesión correcto.',
            'usuario' => $datosUsuario,
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_documento' => ['required', 'integer', 'min:100', 'max:4294967295', 'unique:usuario,id_documento'],
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'apellido' => ['required', 'string', 'min:3', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuario,correo'],
            'contrasena' => ['required', 'string', 'min:6'],
            'confirmacion' => ['required', 'same:contrasena'],
            'aceptaTerminos' => ['accepted'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'mensaje' => $validator->errors()->first(),
            ], 422);
        }

        DB::table('usuario')->insert([
            'id_documento' => (int) $request->input('id_documento'),
            'nombre' => trim((string) $request->input('nombre')),
            'apellido' => trim((string) $request->input('apellido')),
            'correo' => mb_strtolower(trim((string) $request->input('correo'))),
            'contrasena' => Hash::make((string) $request->input('contrasena')),
            'rol' => 'cliente',
            'fecha_registro' => now()->toDateString(),
        ]);

        return response()->json([
            'ok' => true,
            'mensaje' => 'Tu cuenta se creó correctamente. Ya puedes iniciar sesión.',
        ], 201);
    }

    public function session(Request $request): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'usuario' => $request->session()->get('usuario'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true, 'mensaje' => 'Sesión cerrada.']);
    }
}
