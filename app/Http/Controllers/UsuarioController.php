<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderByDesc('id_usuario')->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_usuario'     => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'correo_electronico' => 'required|email|max:100|unique:usuarios,correo_electronico',
            'contrasena'         => 'required|string|min:6|max:255',
            'tipo_usuario'       => 'required|string|in:Super admin,Integrante externo,ONG,Empresa',
            'activo'             => 'nullable|boolean',
        ]);

        $data['contrasena'] = Hash::make($data['contrasena']);
        $data['activo']     = $request->boolean('activo');

        Usuario::create($data);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado');
    }

    public function show(Usuario $usuario)
    {
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $data = $request->validate([
            'nombre_usuario'     => 'required|string|max:50|unique:usuarios,nombre_usuario,'.$usuario->id_usuario.',id_usuario',
            'correo_electronico' => 'required|email|max:100|unique:usuarios,correo_electronico,'.$usuario->id_usuario.',id_usuario',
            'contrasena'         => 'nullable|string|min:6|max:255',
            'tipo_usuario'       => 'required|string|in:Super admin,Integrante externo,ONG,Empresa',
            'activo'             => 'nullable|boolean',
        ]);

        if (!empty($data['contrasena'])) {
            $data['contrasena'] = Hash::make($data['contrasena']);
        } else {
            unset($data['contrasena']);
        }

        $data['activo'] = $request->boolean('activo');

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado');
    }
}
