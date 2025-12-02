<?php

namespace App\Http\Controllers;

use App\Models\Foco;
use App\Models\Aula;
use Illuminate\Http\Request;

class FocoController extends Controller
{
    public function index()
    {
        // Traemos los focos con su aula para saber de dónde son
        $focos = Foco::with('aula')->get();
        return view('focos.index', compact('focos'));
    }

    // El CREATE y STORE ya no son tan necesarios manualmente porque se crean con el Aula,
    // pero los dejamos por si acaso se rompe algo y necesitas crear uno manual.
    public function create()
    {
        $aulas = Aula::all();
        return view('focos.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'estado' => 'required|boolean',
            'intensidad' => 'required|integer|min:0|max:100',
        ]);
        Foco::create($request->all());
        return redirect()->route('focos.index')->with('success', 'Foco creado.');
    }

    public function edit(Foco $foco)
    {
        $aulas = Aula::all();
        return view('focos.edit', compact('foco', 'aulas'));
    }

    // AQUI ESTA LA MAGIA DE LA ACTUALIZACIÓN
    public function update(Request $request, Foco $foco)
    {
        $request->validate([
            'estado' => 'required|boolean',
            // A veces el slider manda strings, aseguramos que sea entero
            'intensidad' => 'required|integer|min:0|max:100', 
        ]);

        // Si apagan el foco, visualmente la intensidad debería bajar, 
        // pero mantenemos el valor anterior o lo ponemos a 0 según tu preferencia.
        // Aquí actualizamos todo directo.
        $foco->update([
            'estado' => $request->estado,
            'intensidad' => $request->intensidad
        ]);

        // Redirigimos atrás para que parezca una app en tiempo real
        return redirect()->route('focos.index')->with('success', 'Iluminación actualizada.');
    }

    public function destroy(Foco $foco)
    {
        $foco->delete();
        return redirect()->route('focos.index')->with('success', 'Foco eliminado.');
    }
}
