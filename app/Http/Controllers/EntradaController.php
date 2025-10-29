<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\EntradaModel as Entrada;
use App\Models\CodigoBarra;
use App\Models\Kardex;
use App\Models\Catalogo;

class EntradaController extends Controller
{
    public function escaneo()
    {
        return view('entradas.escaneo');
    }
    public function registrarEscaneo(Request $request)
    {
        $request->validate([
            'codigo_barras' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $codigo = CodigoBarra::where('codigo_barras', $request->codigo_barras)->first();

            if (!$codigo) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Código no reconocido. Genera el código antes de escanear.',
                ]);
            }
            $entrada = Entrada::create([
                'codigo_barras' => $codigo->codigo_barras,
                'item_id'       => $codigo->item_id,
                'descripcion'   => $codigo->descripcion,
                'lote'          => $codigo->lote,
                'caducidad'     => $codigo->caducidad,
                'cantidad'      => $codigo->cantidad,
                'fecha_entrada' => now()->toDateString(),
                'hora_entrada'  => now()->toTimeString(),
                'destino'       => $codigo->destino,
                'catalogo'      => $codigo->catalogo,
            ]);

            $kardex = Kardex::where('codigo_barras', $codigo->codigo_barras)->first();

            if ($kardex) {
                $kardex->existencias += $codigo->cantidad;
                $kardex->cantidad += $codigo->cantidad;
                $kardex->updated_at = now();
                $kardex->save();
            } else {
                Kardex::create([
                    'codigo_barras' => $codigo->codigo_barras,
                    'item_id'       => $codigo->item_id,
                    'descripcion'   => $codigo->descripcion,
                    'lote'          => $codigo->lote,
                    'caducidad'     => $codigo->caducidad,
                    'cantidad'      => $codigo->cantidad,
                    'existencias'   => $codigo->cantidad,
                    'destino'       => $codigo->destino,
                    'catalogo'      => $codigo->catalogo,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            $catalogo = Catalogo::where('codigo_barras', $codigo->codigo_barras)->first();

            if ($catalogo) {
                $catalogo->existencias += $codigo->cantidad;
                $catalogo->cantidad += $codigo->cantidad;
                $catalogo->updated_at = now();
                $catalogo->save();
            } else {
                Catalogo::create([
                    'codigo_barras' => $codigo->codigo_barras,
                    'item_id'       => $codigo->item_id,
                    'descripcion'   => $codigo->descripcion,
                    'gtin'          => $codigo->gtin ?? null,
                    'lote'          => $codigo->lote,
                    'caducidad'     => $codigo->caducidad,
                    'cantidad'      => $codigo->cantidad,
                    'existencias'   => $codigo->cantidad,
                    'destino'       => $codigo->destino,
                    'catalogo'      => $codigo->catalogo,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => '✅ Entrada registrada correctamente. Kardex y catálogo actualizados.',
                'data' => [
                    'descripcion' => $codigo->descripcion,
                    'lote'        => $codigo->lote,
                    'catalogo'    => $codigo->catalogo,
                ],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => '❌ Error al procesar la entrada.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
