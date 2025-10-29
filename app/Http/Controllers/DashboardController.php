<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrada;
use App\Models\Salida;
use App\Models\Catalogo;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {
        $hoy = Carbon::today();
        $entradasHoy = Entrada::whereDate('created_at', $hoy)->count();
        $salidasHoy = Salida::whereDate('created_at', $hoy)->count();
        $totalArticulos = Catalogo::sum('existencias');
        $productosCaducidad = Catalogo::whereBetween('caducidad', [
            Carbon::today(),
            Carbon::today()->addDays(30)
        ])->count();
        return view('dashboard', compact(
            'entradasHoy',
            'salidasHoy',
            'totalArticulos',
            'productosCaducidad'
        ));
    }
}
