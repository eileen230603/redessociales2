<?php

namespace App\Http\Controllers;

use App\Models\Ong;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OngController extends Controller
{
    public function index()
    {
        $ongs = Ong::with('usuario')->orderByDesc('id_usuario')->paginate(10);
        return view('ongs.index', compact('ongs'));
    }

    public function create()
    {
        // Puedes listar todos o solo los que NO tienen ONG aún
        $usuarios = Usuario::orderBy('nombre_usuario')->get();
        return view('ongs.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario'        => 'required|exists:usuarios,id_usuario|unique:ongs,id_usuario',
            'nombre'            => 'required|string|max:100',
            'correo_electronico'=> 'nullable|email|max:120',
            'telefono'          => 'nullable|string|max:20',
            'pais_telefono'     => 'nullable|string|max:5',
            'sitio_web'         => 'nullable|string|max:200',
            'direccion'         => 'nullable|string|max:200',
            'descripcion'       => 'nullable|string',
            'logo'              => 'nullable|image|max:2048',
            'activo'            => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('ongs', 'public');
        }

        $data['activo'] = $request->boolean('activo');

        Ong::create($data);

        return redirect()->route('ongs.index')->with('ok', 'ONG creada');
    }

    public function show(Ong $ong)
    {
        return view('ongs.show', compact('ong'));
    }

    public function edit(Ong $ong)
    {
        // No permitimos cambiar el id_usuario (PK) en update para evitar líos
        return view('ongs.edit', compact('ong'));
    }

    public function update(Request $request, Ong $ong)
    {
        $data = $request->validate([
            'nombre'            => 'required|string|max:100',
            'correo_electronico'=> 'nullable|email|max:120',
            'telefono'          => 'nullable|string|max:20',
            'pais_telefono'     => 'nullable|string|max:5',
            'sitio_web'         => 'nullable|string|max:200',
            'direccion'         => 'nullable|string|max:200',
            'descripcion'       => 'nullable|string',
            'logo'              => 'nullable|image|max:2048',
            'activo'            => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($ong->logo_path) {
                Storage::disk('public')->delete($ong->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('ongs', 'public');
        }

        $data['activo'] = $request->boolean('activo');

        $ong->update($data);

        return redirect()->route('ongs.index')->with('ok', 'ONG actualizada');
    }

    public function destroy(Ong $ong)
    {
        if ($ong->logo_path) {
            Storage::disk('public')->delete($ong->logo_path);
        }
        $ong->delete();
        return redirect()->route('ongs.index')->with('ok', 'ONG eliminada');
    }
}
