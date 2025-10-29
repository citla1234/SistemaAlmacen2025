<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CodigoQr;
use App\Models\Kardex;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Illuminate\Support\Str;

class GeneradorController extends Controller
{
    /**
     * 🧩 Vista principal del generador
     */
    public function index()
    {
        return view('generador.index');
    }

    /**
     * 🧾 Generar códigos QR y de barras
     */
    public function generar(Request $request)
    {
        $request->validate([
            'catalogo' => 'required|string|max:50',
            'descripcion' => 'required|string|max:255',
            'lote' => 'required|string|max:100',
            'caducidad' => 'required|date',
            'cantidad' => 'required|integer|min:1|max:1000',
        ]);

        $codigos = [];

        for ($i = 0; $i < $request->cantidad; $i++) {
            // 🔢 Generar código único
            $codigo = strtoupper(Str::random(10));

            // 🖼️ Generar código QR
            $qrPath = "storage/codigos_qr/qr_{$codigo}.png";
            $qrImage = QrCode::format('png')
                ->size(200)
                ->generate("Codigo: $codigo | Lote: {$request->lote} | Caducidad: {$request->caducidad}");
            file_put_contents(public_path($qrPath), $qrImage);

            // 🏷️ Generar código de barras
            $barcodePath = "storage/codigos_barras/barcode_{$codigo}.png";
            $barcode = new BarcodeGeneratorPNG();
            file_put_contents(public_path($barcodePath), $barcode->getBarcode($codigo, $barcode::TYPE_CODE_128));

            // 📦 Guardar registro en la base de datos
            $nuevo = CodigoQr::create([
                'codigo' => $codigo,
                'codigo_qr' => $qrPath,
                'codigo_barras' => $barcodePath,
                'descripcion' => $request->descripcion,
                'lote' => $request->lote,
                'caducidad' => $request->caducidad,
                'cantidad' => 1,
                'catalogo' => $request->catalogo,
                'referencia' => $request->referencia,
                'id_compra' => $request->id_compra,
                'factura' => $request->factura,
                'destino' => $request->destino,
                'motivo' => $request->motivo,
                'contrato' => $request->contrato,
                'remision' => $request->remision,
                'tipo_movimiento' => 'entrada',
                'estado' => 'en_almacen',
                'fecha_entrada' => now()->toDateString(),
                'hora_entrada' => now()->toTimeString(),
            ]);

            // 📘 Registrar también en el Kardex
            Kardex::create([
                'codigo_qr' => $nuevo->codigo_qr,
                'codigo_barras' => $nuevo->codigo_barras,
                'descripcion' => $nuevo->descripcion,
                'gtin' => $nuevo->codigo,
                'lote' => $nuevo->lote,
                'caducidad' => $nuevo->caducidad,
                'cantidad' => $nuevo->cantidad,
                'serie' => $nuevo->serie,
                'catalogo' => $nuevo->catalogo,
                'tipo_movimiento' => 'entrada',
                'estado' => 'en_almacen',
                'fecha_entrada' => $nuevo->fecha_entrada,
                'hora_entrada' => $nuevo->hora_entrada,
            ]);

            $codigos[] = [
                'ruta_barras' => $barcodePath,
                'codigo' => $codigo,
                'descripcion' => $request->descripcion,
                'lote' => $request->lote,
                'caducidad' => $request->caducidad,
                'catalogo' => $request->catalogo,
            ];
        }

        // Enviar datos a la vista de impresión
        $empresa = "Opciones Médicas de Equipamiento";
        return view('generador.imprimir', compact('codigos', 'empresa'));
    }
}
