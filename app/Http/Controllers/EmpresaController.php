<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresas = Empresa::with('usuario')->orderByDesc('id_usuario')->paginate(10);
        return view('empresas.index', compact('empresas'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('nombre_usuario')->get();
        return view('empresas.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario'        => 'required|exists:usuarios,id_usuario|unique:empresas,id_usuario',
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
            $data['logo_path'] = $request->file('logo')->store('empresas', 'public');
        }

        $data['activo'] = $request->boolean('activo');

        Empresa::create($data);

        return redirect()->route('empresas.index')->with('ok', 'Empresa creada');
    }

    public function show(Empresa $empresa)
    {
        return view('empresas.show', compact('empresa'));
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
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
            if ($empresa->logo_path) {
                Storage::disk('public')->delete($empresa->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('empresas', 'public');
        }

        $data['activo'] = $request->boolean('activo');

        $empresa->update($data);

        return redirect()->route('empresas.index')->with('ok', 'Empresa actualizada');
    }

    public function destroy(Empresa $empresa)
    {
        if ($empresa->logo_path) {
            Storage::disk('public')->delete($empresa->logo_path);
        }
        $empresa->delete();
        return redirect()->route('empresas.index')->with('ok', 'Empresa eliminada');
    }
}
