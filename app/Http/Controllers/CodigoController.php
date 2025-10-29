<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;

class CodigoController extends Controller
{
    /**
     * 📘 Muestra la vista del generador de códigos QR.
     */
    public function index()
    {
        return view('generador.index');
    }

    /**
     * ⚙️ Genera los códigos QR basados en los datos del formulario.
     * Versión optimizada para velocidad.
     */
    public function generar(Request $request)
    {
        // ⏱️ Permitir más tiempo de ejecución
        ini_set('max_execution_time', 120);

        // ✅ Validación de datos del formulario
        $request->validate([
            'catalogo'   => 'required|string|max:100',
            'descripcion'=> 'required|string|max:255',
            'codigo'     => 'required|string|max:100',
            'lote'       => 'required|string|max:100',
            'caducidad'  => 'required|date',
            'cantidad'   => 'required|integer|min:1|max:500',
            'referencia' => 'nullable|string|max:255',
            'id_compra'  => 'nullable|string|max:100',
            'factura'    => 'nullable|string|max:100',
            'destino'    => 'nullable|string|max:255',
            'motivo'     => 'nullable|string|max:255',
            'contrato'   => 'nullable|string|max:100',
            'remision'   => 'nullable|string|max:100',
        ]);

        $empresa = "Opciones Médicas de Equipamiento";
        $codigos = [];

        // 📂 Crear carpeta si no existe
        $folder = public_path('qrcodes');
        if (!File::exists($folder)) File::makeDirectory($folder, 0755, true);

        // 🧩 Prepara el texto base del QR (evita repetir cadenas)
        $baseText = "Empresa: {$empresa}\n"
            . "Catálogo: {$request->catalogo}\n"
            . "Descripción: {$request->descripcion}\n"
            . "Lote: {$request->lote}\n"
            . "Caducidad: {$request->caducidad}\n"
            . "Referencia: {$request->referencia}\n"
            . "ID Compra: {$request->id_compra}\n"
            . "Factura: {$request->factura}\n"
            . "Destino: {$request->destino}\n"
            . "Motivo: {$request->motivo}\n"
            . "Contrato: {$request->contrato}\n"
            . "Remisión: {$request->remision}\n";

        // 🚀 Generar los códigos en memoria y guardar al final
        $batch = [];

        for ($i = 1; $i <= $request->cantidad; $i++) {
            // Crear código único incremental
            $codigoGenerado = strtoupper($request->codigo) . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);

            // Combinar datos del QR
            $data = $baseText . "Código: {$codigoGenerado}";

            // Generar QR (optimizado)
            $svg = QrCode::format('svg')
                ->size(200)
                ->errorCorrection('L')
                ->generate($data);

            // Definir nombre y ruta
            $nombreArchivo = "qr_{$request->catalogo}_" . uniqid() . ".svg";
            $ruta = 'qrcodes/' . $nombreArchivo;

            // Guardar en lote para escritura final
            $batch[$ruta] = $svg;

            // Agregar datos para la vista
            $codigos[] = [
                'ruta'        => $ruta,
                'codigo'      => $codigoGenerado,
                'catalogo'    => ucfirst($request->catalogo),
                'descripcion' => $request->descripcion,
                'lote'        => $request->lote,
                'caducidad'   => $request->caducidad,
                'empresa'     => $empresa
            ];
        }

        // 💾 Escribir todos los SVG al disco en bloque
        foreach ($batch as $ruta => $svg) {
            file_put_contents(public_path($ruta), $svg);
        }

        // Retornar la vista de impresión
        return view('generador.imprimir', compact('codigos', 'empresa'));
    }

    /**
     * 🖨️ Reimprimir códigos QR ya existentes.
     */
    public function imprimir()
    {
        $empresa = "Opciones Médicas de Equipamiento";
        $archivos = File::files(public_path('qrcodes'));

        $codigos = collect($archivos)->map(fn($f) => [
            'ruta' => 'qrcodes/' . $f->getFilename(),
            'empresa' => $empresa,
            'descripcion' => '',
            'lote' => '',
            'caducidad' => '',
            'codigo' => ''
        ]);

        return view('generador.imprimir', compact('codigos', 'empresa'));
    }
}
