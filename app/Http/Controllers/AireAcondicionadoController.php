<?php

namespace App\Http\Controllers;

use App\Models\AireAcondicionado;
use App\Models\Aula;
use Illuminate\Http\Request;

class AireAcondicionadoController extends Controller
{
    public function index()
    {
        $aires = AireAcondicionado::with('aula')->get();
        return view('aires.index', compact('aires'));
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('aires.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'estado' => 'required|boolean',
            'temperatura' => 'required|integer|min:16|max:30',
        ]);
        AireAcondicionado::create($request->all());
        return redirect()->route('aires.index')->with('success', 'Aire acondicionado instalado.');
    }

    public function edit(AireAcondicionado $aire) // Laravel usa 'aire' si la ruta es /aires/{aire}
    {
        $aulas = Aula::all();
        return view('aires.edit', compact('aire', 'aulas'));
    }

    public function update(Request $request, $id)
    {
        // A veces el resource binding falla con nombres largos, usamos $id directo
        $aire = AireAcondicionado::findOrFail($id);

        $request->validate([
            'estado' => 'required|boolean',
            'temperatura' => 'required|integer|min:16|max:30',
        ]);

        $aire->update([
            'estado' => $request->estado,
            'temperatura' => $request->temperatura
        ]);

        return redirect()->route('aires.index')->with('success', 'Climatización actualizada.');
    }

    public function destroy($id)
    {
        $aire = AireAcondicionado::findOrFail($id);
        $aire->delete();
        return redirect()->route('aires.index')->with('success', 'Dispositivo eliminado.');
    }
}