<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catalogo;

class CatalogoController extends Controller
{

    public function index()
    {
        $amarilla = Catalogo::where('catalogo', 'LIKE', '%amarilla%')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'amarilla_page');

        $verde = Catalogo::where('catalogo', 'LIKE', '%verde%')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'verde_page');

        $roja = Catalogo::where('catalogo', 'LIKE', '%roja%')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'roja_page');

        $morada = Catalogo::where('catalogo', 'LIKE', '%morada%')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'morada_page');

        $totalAmarilla = Catalogo::where('catalogo', 'LIKE', '%amarilla%')->count();
        $totalVerde    = Catalogo::where('catalogo', 'LIKE', '%verde%')->count();
        $totalRoja     = Catalogo::where('catalogo', 'LIKE', '%roja%')->count();
        $totalMorada   = Catalogo::where('catalogo', 'LIKE', '%morada%')->count();

        return view('catalogos.index', compact(
            'amarilla',
            'verde',
            'roja',
            'morada',
            'totalAmarilla',
            'totalVerde',
            'totalRoja',
            'totalMorada'
        ));
    }
}
