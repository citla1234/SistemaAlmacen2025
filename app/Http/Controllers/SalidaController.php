<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Salida;
use App\Models\CodigoBarra;
use App\Models\Kardex;
use App\Models\Catalogo;

class SalidaController extends Controller
{
    /**
     * 📤 Vista del escáner de salidas
     */
    public function escaneo()
    {
        return view('salidas.escaneo');
    }

    /**
     * 📤 Registrar una salida (por escaneo)
     */
    public function registrarSalida(Request $request)
    {
        $request->validate([
            'codigo_barras' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // 🔍 Buscar el código en la tabla de códigos de barras
            $codigo = CodigoBarra::where('codigo_barras', $request->codigo_barras)->first();

            if (!$codigo) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Código no encontrado. Asegúrate de que exista antes de registrar la salida.'
                ]);
            }

            // 🔹 Buscar existencia actual en el Kardex
            $kardex = Kardex::where('codigo_barras', $codigo->codigo_barras)->first();

            if (!$kardex || $kardex->existencias <= 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => '🚫 No hay existencias disponibles en el Kardex para este producto.'
                ]);
            }

            // ✅ Registrar la salida
            Salida::create([
                'codigo_barras' => $codigo->codigo_barras,
                'item_id'       => $codigo->item_id,
                'descripcion'   => $codigo->descripcion,
                'lote'          => $codigo->lote,
                'caducidad'     => $codigo->caducidad,
                'cantidad'      => $codigo->cantidad,
                'fecha_salida'  => now()->toDateString(),
                'hora_salida'   => now()->toTimeString(),
                'tipo_movimiento' => 'Salida',
                'estado'        => 'completado',
                'destino'       => $codigo->destino,
                'catalogo'      => $codigo->catalogo,
            ]);
            $kardex->existencias -= $codigo->cantidad;
            $kardex->updated_at = now();

            if ($kardex->existencias <= 0) {
                $kardex->delete();
            } else {
                $kardex->save();
            }

            $catalogo = Catalogo::where('codigo_barras', $codigo->codigo_barras)->first();

            if ($catalogo) {
                $catalogo->existencias -= $codigo->cantidad;
                $catalogo->updated_at = now();

                if ($catalogo->existencias <= 0) {
                    $catalogo->delete();
                } else {
                    $catalogo->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => '✅ Salida registrada correctamente. Kardex y Catálogo actualizados.',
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
                'message' => '❌ Error al procesar la salida.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
