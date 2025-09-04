<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Ong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with('ong')->orderByDesc('evento_id')->paginate(10);
        return view('eventos.index', compact('eventos'));
    }

    public function create()
    {
        // Importante: el value del <option> debe ser el id_usuario de la ONG
        $ongs = Ong::orderBy('nombre')->get();
        return view('eventos.create', compact('ongs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'       => 'required|string|max:200',
            'descripcion'  => 'nullable|string',
            'f_inicio'     => 'required|date',
            'f_final'      => 'nullable|date|after_or_equal:f_inicio',
            'locacion'     => 'nullable|string|max:250',
            'ong_id'       => 'required|exists:ongs,id_usuario', // <- clave
            'tipo_evento'  => 'nullable|string|max:100',
            'banner'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('eventos', 'public');
        }

        $evento = Evento::create($data);

        return redirect()->route('eventos.index')->with('ok', 'Evento creado (#'.$evento->evento_id.')');
    }

    public function show(Evento $evento)
    {
        $evento->load('ong');
        return view('eventos.show', compact('evento'));
    }

    public function edit(Evento $evento)
    {
        $ongs = Ong::orderBy('nombre')->get();
        return view('eventos.edit', compact('evento','ongs'));
    }

    public function update(Request $request, Evento $evento)
    {
        $data = $request->validate([
            'titulo'       => 'required|string|max:200',
            'descripcion'  => 'nullable|string',
            'f_inicio'     => 'required|date',
            'f_final'      => 'nullable|date|after_or_equal:f_inicio',
            'locacion'     => 'nullable|string|max:250',
            'ong_id'       => 'required|exists:ongs,id_usuario',
            'tipo_evento'  => 'nullable|string|max:100',
            'banner'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('banner')) {
            if ($evento->banner_path) {
                Storage::disk('public')->delete($evento->banner_path);
            }
            $data['banner_path'] = $request->file('banner')->store('eventos', 'public');
        }

        $evento->update($data);

        return redirect()->route('eventos.index')->with('ok', 'Evento actualizado');
    }

    public function destroy(Evento $evento)
    {
        if ($evento->banner_path) {
            Storage::disk('public')->delete($evento->banner_path);
        }
        $evento->delete();
        return redirect()->route('eventos.index')->with('ok', 'Evento eliminado');
    }
}
