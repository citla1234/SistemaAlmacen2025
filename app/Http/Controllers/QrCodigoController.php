<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CodigoQr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Carbon\Carbon;

class QrCodigoController extends Controller
{
    public function index()
    {
        return view('generador.index');
    }

    public function generar(Request $request)
    {
        $request->validate([
            'catalogo'    => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'lote'        => 'required|string|max:100',
            'caducidad'   => 'required|date',
            'cantidad'    => 'required|integer|min:1',
            'destino'     => 'required|string|max:255',
        ]);

        try {
            $generator = new BarcodeGeneratorPNG();
            $empresa = "Opciones Médicas de Equipamiento";
            $codigos = [];
            $folder = 'codigos';

            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            for ($i = 1; $i <= $request->cantidad; $i++) {
                $codigo = strtoupper('OME' . preg_replace('/\s+/', '', $request->catalogo) . Str::random(8));
                $png = $generator->getBarcode($codigo, $generator::TYPE_CODE_128);

                $filename = $folder . '/' . $codigo . '.png';
                Storage::disk('public')->put($filename, $png);
                $rutaPublica = 'storage/' . $filename;

                CodigoQr::create([
                    'codigo'        => $codigo,
                    'catalogo'      => $request->catalogo,
                    'descripcion'   => $request->descripcion,
                    'lote'          => $request->lote,
                    'caducidad'     => $request->caducidad,
                    'cantidad'      => 1,
                    'codigo_barras' => $rutaPublica,
                    'destino'       => $request->destino,
                    'tipo_movimiento' => 'entrada',
                    'estado'          => 'en_almacen',
                ]);

                $codigos[] = [
                    'codigo'      => $codigo,
                    'ruta_barras' => $rutaPublica,
                    'descripcion' => $request->descripcion,
                    'lote'        => $request->lote,
                    'caducidad'   => $request->caducidad,
                    'catalogo'    => $request->catalogo,
                ];
            }

            return view('generador.imprimir', compact('empresa', 'codigos'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
