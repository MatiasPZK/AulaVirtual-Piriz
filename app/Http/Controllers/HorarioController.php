<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Aula;
use App\Models\Materia;
use App\Models\Docente;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    /**
     * Muestra el calendario de horarios.
     */
    public function index()
    {
        // Traemos todos los horarios ordenados por hora
        $horarios = Horario::with(['aula', 'materia', 'docente'])
                    ->orderBy('hora_inicio')
                    ->get();
                    
        // Agrupamos por día para facilitar la vista tipo calendario
        $horariosPorDia = $horarios->groupBy('dia');

        return view('horarios.index', compact('horariosPorDia'));
    }

    public function create()
    {
        $aulas = Aula::all();
        $materias = Materia::all();
        $docentes = Docente::all();
        return view('horarios.create', compact('aulas', 'materias', 'docentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'docente_id' => 'required|exists:docentes,id',
            'dia' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
        ]);

        // VALIDACIÓN PRO: Evitar superposición de horarios en la misma aula
        $solapamiento = Horario::where('aula_id', $request->aula_id)
            ->where('dia', $request->dia)
            ->where(function ($query) use ($request) {
                $query->where('hora_inicio', '<', $request->hora_fin)
                      ->where('hora_fin', '>', $request->hora_inicio);
            })
            ->exists();

        if ($solapamiento) {
            return back()
                ->withInput()
                ->withErrors(['hora_inicio' => '¡Conflicto! El aula ya está ocupada en ese horario.']);
        }

        Horario::create($request->all());

        return redirect()->route('horarios.index')->with('success', 'Clase agendada correctamente.');
    }

    public function destroy(Horario $horario)
    {
        $horario->delete();
        return redirect()->route('horarios.index')->with('success', 'Horario eliminado.');
    }
}