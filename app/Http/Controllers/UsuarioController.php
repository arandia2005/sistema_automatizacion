<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Requests\UsuarioRequest;

class UsuarioController extends Controller
{
    // LISTAR
    public function index()
    {
        $usuarios = Usuario::all();

        if ($usuarios->isEmpty()) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'No existen usuarios registrados'
            ], 404);
        }

        return response()->json(
            $usuarios,
            200
        );
    }

    // GUARDAR
    public function store(UsuarioRequest $request)
    {
        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contraseña' => bcrypt($request->contraseña),
            'telefono' => $request->telefono
        ]);

        return response()->json($usuario, 201);
    }

    // MOSTRAR
    public function show($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json(
            $usuario,
            200
        );
    }

    // ACTUALIZAR
    public function update(UsuarioRequest $request, $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        $usuario->update([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'telefono' => $request->telefono
        ]);

        return response()->json($usuario, 200);
    }

    // ELIMINAR
    public function destroy($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'mensaje' => 'Usuario eliminado'
        ], 200);
    }
} 