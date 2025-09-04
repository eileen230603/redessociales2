<?php

namespace App\Http\Controllers;

use App\Models\Invitado;
use App\Models\Evento;
use Illuminate\Http\Request;

class InvitadoController extends Controller
{
    public function index()
    {
        $invitados = Invitado::with('evento')->orderByDesc('invitado_id')->paginate(10);
        return view('invitados.index', compact('invitados'));
    }

    public function create()
    {
        $eventos = Evento::orderByDesc('evento_id')->get();
        return view('invitados.create', compact('eventos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'evento_id'     => 'required|exists:eventos,evento_id',
            'nombre'        => 'required|string|max:100',
            'email'         => 'nullable|email|max:120',
            'carnet'        => 'nullable|string|max:30',
            'numero'        => 'nullable|string|max:30',
            'asistencia'    => 'nullable|boolean',
            'tipo_invitado' => 'required|string|max:20',
            'activo'        => 'nullable|boolean',
        ]);

        $data['asistencia'] = $request->boolean('asistencia');
        $data['activo']     = $request->boolean('activo');

        Invitado::create($data);

        return redirect()->route('invitados.index')->with('ok', 'Invitado creado');
    }

    public function show(Invitado $invitado)
    {
        $invitado->load('evento');
        return view('invitados.show', compact('invitado'));
    }

    public function edit(Invitado $invitado)
    {
        $eventos = Evento::orderByDesc('evento_id')->get();
        return view('invitados.edit', compact('invitado', 'eventos'));
    }

    public function update(Request $request, Invitado $invitado)
    {
        $data = $request->validate([
            'evento_id'     => 'required|exists:eventos,evento_id',
            'nombre'        => 'required|string|max:100',
            'email'         => 'nullable|email|max:120',
            'carnet'        => 'nullable|string|max:30',
            'numero'        => 'nullable|string|max:30',
            'asistencia'    => 'nullable|boolean',
            'tipo_invitado' => 'required|string|max:20',
            'activo'        => 'nullable|boolean',
        ]);

        $data['asistencia'] = $request->boolean('asistencia');
        $data['activo']     = $request->boolean('activo');

        $invitado->update($data);

        return redirect()->route('invitados.index')->with('ok', 'Invitado actualizado');
    }

    public function destroy(Invitado $invitado)
    {
        $invitado->delete();
        return redirect()->route('invitados.index')->with('ok', 'Invitado eliminado');
    }
}
