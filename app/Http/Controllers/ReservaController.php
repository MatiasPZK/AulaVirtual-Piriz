<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Aula;
use App\Models\Materia;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['aula', 'materia'])->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $aulas = Aula::all();
        $materias = Materia::all();
        return view('reservas.create', compact('aulas', 'materias'));
    }

    /**
     * LOGICA PRO: Validar que no haya choque de horarios.
     */
    public function store(Request $request)
    {
        // 1. Validaciones básicas de formato
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'fecha' => 'required|date|after_or_equal:today', // No permitir reservar en el pasado
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio', // La hora fin debe ser después de la inicio
        ], [
            'fecha.after_or_equal' => 'No puedes hacer reservas en fechas pasadas.',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        // 2. LOGICA DE COLISIÓN (El corazón del sistema Pro)
        // Buscamos si existe alguna reserva en la MISMA aula y MISMA fecha...
        $existeChoque = Reserva::where('aula_id', $request->aula_id)
            ->where('fecha', $request->fecha)
            ->where(function ($query) use ($request) {
                // ...que se solape con el horario que intentamos crear.
                // Lógica: (InicioNuevo < FinViejo) Y (FinNuevo > InicioViejo)
                $query->where('hora_inicio', '<', $request->hora_fin)
                      ->where('hora_fin', '>', $request->hora_inicio);
            })
            ->exists();

        if ($existeChoque) {
            // Si hay choque, volvemos atrás con un error y NO guardamos.
            return back()
                ->withInput() // Mantiene los datos que el usuario escribió
                ->withErrors(['hora_inicio' => '¡El aula ya está ocupada en ese horario! Intenta con otro horario u otra aula.']);
        }

        // 3. Si no hay choque, guardamos la reserva
        Reserva::create($request->all());

        return redirect()->route('reservas.index')->with('success', 'Reserva creada con éxito.');
    }

    public function edit(Reserva $reserva)
    {
        $aulas = Aula::all();
        $materias = Materia::all();
        return view('reservas.edit', compact('reserva', 'aulas', 'materias'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
        ]);

        // Validar choque al editar (excluyendo la reserva actual para que no choque consigo misma)
        $existeChoque = Reserva::where('aula_id', $request->aula_id)
            ->where('fecha', $request->fecha)
            ->where('id', '!=', $reserva->id) // <--- Importante: ignoramos la reserva que estamos editando
            ->where(function ($query) use ($request) {
                $query->where('hora_inicio', '<', $request->hora_fin)
                      ->where('hora_fin', '>', $request->hora_inicio);
            })
            ->exists();

        if ($existeChoque) {
            return back()->withInput()->withErrors(['hora_inicio' => 'Conflicto de horarios: El aula está ocupada en ese intervalo.']);
        }

        $reserva->update($request->all());

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada.');
    }
}