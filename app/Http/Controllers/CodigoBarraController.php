<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CodigoBarra;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CodigoBarraController extends Controller
{
    /**
     * 📄 Mostrar la vista principal del generador
     */
    public function index()
    {
        return view('generador.index');
    }

    /**
     * 🧾 Generar y guardar códigos de barras
     */
    public function generar(Request $request)
    {
        $request->validate([
            'catalogo' => 'required|string',
            'descripcion' => 'required|string|max:255',
            'lote' => 'required|string|max:100',
            'caducidad' => 'required|date',
            'cantidad' => 'required|integer|min:1',
        ]);

        $generator = new BarcodeGeneratorPNG();
        $codigos = [];

        for ($i = 1; $i <= $request->cantidad; $i++) {
            // Generar número único de 12 dígitos (formato numérico)
            $codigo = str_pad(mt_rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);

            // Generar imagen de código de barras
            $barcodeImage = $generator->getBarcode($codigo, $generator::TYPE_CODE_128);

            // Ruta donde se guarda la imagen
            $ruta = 'img/codigos/' . $codigo . '.png';
            $rutaCompleta = public_path($ruta);

            // Crear carpeta si no existe
            if (!file_exists(public_path('img/codigos'))) {
                mkdir(public_path('img/codigos'), 0777, true);
            }

            // Guardar imagen
            file_put_contents($rutaCompleta, $barcodeImage);

            // Registrar en la base de datos
            CodigoBarra::create([
                'codigo_barras' => $codigo,
                'item_id'       => $codigo,
                'descripcion'   => $request->descripcion,
                'lote'          => $request->lote,
                'caducidad'     => $request->caducidad,
                'cantidad'      => 1,
                'destino'       => 'Almacén A',
                'catalogo'      => $this->getNombreCatalogo($request->catalogo),
                'ruta_barras'   => $ruta,
            ]);

            // Guardar en array para mostrar en impresión inmediata
            $codigos[] = [
                'ruta' => $ruta,
                'codigo' => $codigo,
                'descripcion' => $request->descripcion,
                'lote' => $request->lote,
                'caducidad' => $request->caducidad,
                'catalogo' => $this->getNombreCatalogo($request->catalogo),
                'destino' => 'Almacén A',
            ];
        }

        return view('generador.imprimir', [
            'empresa' => 'Opciones Médicas de Equipamiento',
            'codigos' => $codigos
        ]);
    }

    /**
     * 🖨️ Mostrar todos los códigos generados para imprimir
     */
    public function imprimir()
    {
        $codigos = CodigoBarra::orderByDesc('created_at')->get();

        if ($codigos->isEmpty()) {
            return back()->with('warning', '⚠️ No hay códigos de barras generados para imprimir.');
        }

        return view('generador.imprimir', [
            'empresa' => 'Opciones Médicas de Equipamiento',
            'codigos' => $codigos
        ]);
    }

    /**
     * 🏷️ Imprimir un solo código individual
     */
    public function imprimirIndividual($id)
    {
        $codigo = CodigoBarra::findOrFail($id);

        return view('generador.imprimir_individual', [
            'empresa' => 'Opciones Médicas de Equipamiento',
            'codigo' => $codigo
        ]);
    }

    /**
     * 🗑️ Eliminar todos los códigos generados
     */
    public function limpiarTodo()
    {
        CodigoBarra::truncate();
        return back()->with('success', '✅ Todos los códigos de barras fueron eliminados correctamente.');
    }

    /**
     * 🔄 Traducir valor corto del catálogo al nombre completo
     */
    private function getNombreCatalogo($valor)
    {
        return match ($valor) {
            'amarilla' => 'Amarilla 1.5%',
            'verde' => 'Verde 2.25%',
            'roja' => 'Roja 4.25%',
            'morada' => 'Morada Icodextrina',
            default => 'General',
        };
    }
}
