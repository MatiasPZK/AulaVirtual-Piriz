<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Importamos tus modelos para poder contar los datos
use App\Models\Aula;
use App\Models\Docente;
use App\Models\Materia;
use App\Models\Reserva;
use App\Models\Foco;
use App\Models\AireAcondicionado;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Muestra el Dashboard principal con estadísticas.
     */
    public function index()
    {
        // 1. Contamos los registros de la base de datos
        $totalAulas = Aula::count();
        $totalDocentes = Docente::count();
        $totalMaterias = Materia::count();

        // 2. Contamos dispositivos encendidos (asumiendo estado = 1 o 'Encendido')
        // Si no tienes datos aún, esto devolverá 0 y no romperá nada.
        $focosEncendidos = Foco::where('estado', 1)->count();
        $airesEncendidos = AireAcondicionado::where('estado', 1)->count();

        // 3. Reservas para la fecha de hoy
        $reservasHoy = Reserva::whereDate('fecha', Carbon::today())->count();

        // 4. Datos ficticios para el gráfico (luego podemos hacerlo real)
        $datosGrafico = [12, 19, 3, 5, 2, 3];

        // Enviamos todas estas variables a la vista 'home'
        return view('home', compact(
            'totalAulas', 
            'totalDocentes', 
            'totalMaterias',
            'reservasHoy', 
            'focosEncendidos', 
            'airesEncendidos',
            'datosGrafico'
        ));
    }
}