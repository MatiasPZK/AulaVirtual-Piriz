<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Foco; // Importamos el modelo Foco para la automatización
use App\Models\AireAcondicionado; // Importamos el modelo AireAcondicionado
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * Muestra la lista de aulas.
     */
    public function index()
    {
        $aulas = Aula::all();
        return view('aulas.index', compact('aulas'));
    }

    /**
     * Muestra el formulario para crear una nueva aula.
     */
    public function create()
    {
        return view('aulas.create');
    }

    /**
     * Almacena una nueva aula en la base de datos.
     * Incluye validación de capacidad y creación automática de foco y aire.
     */
    public function store(Request $request)
    {
        // 1. Validaciones "Pro"
        $request->validate([
            'nombre' => 'required|string|max:50|unique:aulas,nombre',
            'capacidad' => 'required|integer|min:1|max:60', 
        ], [
            'nombre.unique' => 'Ya existe un aula con ese nombre.',
            'capacidad.max' => 'La capacidad no puede superar los 60 alumnos.',
        ]);

        // 2. Crear el Aula
        $aula = Aula::create($request->all());

        // 3. AUTOMATIZACIÓN: Crear dispositivos
        // A. Foco automáticamente para esta aula
        Foco::create([
            'aula_id' => $aula->id,
            'estado' => 0,      // Apagado por defecto
            'intensidad' => 0   // Sin luz por defecto
        ]);

        // B. Aire Acondicionado automáticamente para esta aula
        AireAcondicionado::create([
            'aula_id' => $aula->id,
            'estado' => 0,      // Apagado por defecto
            'temperatura' => 24 // Temperatura estándar de confort
        ]);

        return redirect()->route('aulas.index')->with('success', 'Aula creada y equipada con luces y clima.');
    }

    /**
     * Muestra el formulario para editar un aula.
     */
    public function edit(Aula $aula)
    {
        return view('aulas.edit', compact('aula'));
    }

    /**
     * Actualiza el aula especificada.
     */
    public function update(Request $request, Aula $aula)
    {
        // Validamos también al editar
        $request->validate([
            'nombre' => 'required|string|max:50|unique:aulas,nombre,' . $aula->id,
            'capacidad' => 'required|integer|min:1|max:60',
        ]);

        $aula->update($request->all());

        return redirect()->route('aulas.index')->with('success', 'Aula actualizada correctamente.');
    }

    /**
     * Elimina el aula especificada.
     */
    public function destroy(Aula $aula)
    {
        // Opcional: Podrías borrar los focos y aires asociados manualmente si tu base de datos no lo hace en cascada
        // Foco::where('aula_id', $aula->id)->delete(); 
        // AireAcondicionado::where('aula_id', $aula->id)->delete();
        
        $aula->delete();
        return redirect()->route('aulas.index')->with('success', 'Aula eliminada correctamente.');
    }
}