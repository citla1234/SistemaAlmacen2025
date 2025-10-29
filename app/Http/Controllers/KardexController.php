<?php

namespace App\Http\Controllers;

use App\Models\Kardex;
use Illuminate\Http\Request;

class KardexController extends Controller
{
    /**
     * 📋 Muestra el inventario general del Kardex con filtros opcionales.
     */
    public function index(Request $request)
    {
        $query = Kardex::query();

        // 🔍 Filtros opcionales
        if ($request->filled('catalogo')) {
            $query->where('catalogo', 'like', "%{$request->catalogo}%");
        }

        if ($request->filled('codigo_barras')) {
            $query->where('codigo_barras', 'like', "%{$request->codigo_barras}%");
        }

        if ($request->filled('descripcion')) {
            $query->where('descripcion', 'like', "%{$request->descripcion}%");
        }

        if ($request->filled('lote')) {
            $query->where('lote', 'like', "%{$request->lote}%");
        }

        if ($request->filled('caducidad')) {
            $query->whereDate('caducidad', $request->caducidad);
        }

        // 🔄 Ordenar por fecha de creación (más recientes primero)
        $rows = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('kardex.index', compact('rows'));
    }

    /**
     * 🧾 Registrar manualmente un nuevo producto en el Kardex (si es necesario).
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo_barras' => 'required|string|max:100|unique:kardex,codigo_barras',
            'item_id' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'lote' => 'required|string|max:100',
            'caducidad' => 'required|date',
            'cantidad' => 'required|integer|min:1',
            'existencias' => 'nullable|integer|min:0',
            'destino' => 'nullable|string|max:150',
            'catalogo' => 'required|string|max:100',
        ]);

        Kardex::create([
            'codigo_barras' => $request->codigo_barras,
            'item_id' => $request->item_id,
            'descripcion' => $request->descripcion,
            'lote' => $request->lote,
            'caducidad' => $request->caducidad,
            'cantidad' => $request->cantidad,
            'existencias' => $request->existencias ?? $request->cantidad,
            'destino' => $request->destino ?? 'Almacén Central',
            'catalogo' => $request->catalogo,
        ]);

        return redirect()->route('kardex.index')->with('success', '✅ Producto registrado correctamente en el Kardex.');
    }

    public function exportar(Request $request)
    {
        // Aquí más adelante podrás generar Excel o PDF.
    }
}
