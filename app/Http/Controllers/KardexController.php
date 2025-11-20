<?php

namespace App\Http\Controllers;

use App\Models\Kardex;
use App\Models\Entrada;
use App\Models\Salida;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KardexController extends Controller
{
    public function index(Request $request)
    {
        $query = Kardex::query();

        if ($request->filled('catalogo')) {
            $query->where('catalogo', 'like', "%{$request->catalogo}%");
        }

        if ($request->filled('semana')) {
            $año = substr($request->semana, 0, 4);
            $numeroSemana = substr($request->semana, 6, 2);
            $inicioSemana = Carbon::now()->setISODate($año, $numeroSemana)->startOfWeek();
            $finSemana = Carbon::now()->setISODate($año, $numeroSemana)->endOfWeek();
            $query->whereBetween('created_at', [$inicioSemana, $finSemana]);
        }

        $rows = $query->orderBy('created_at', 'desc')->paginate(25);
        return view('kardex.index', compact('rows'));
    }

    // 📥 Descargar Entradas o Salidas por semana
    public function descargar(Request $request)
    {
        $tipo = $request->tipo;
        $catalogo = $request->catalogo;
        $semana = $request->semana;

        if ($semana) {
            $año = substr($semana, 0, 4);
            $numeroSemana = substr($semana, 6, 2);
            $inicioSemana = Carbon::now()->setISODate($año, $numeroSemana)->startOfWeek();
            $finSemana = Carbon::now()->setISODate($año, $numeroSemana)->endOfWeek();
        } else {
            $inicioSemana = Carbon::now()->startOfWeek();
            $finSemana = Carbon::now()->endOfWeek();
            $numeroSemana = Carbon::now()->weekOfYear;
        }

        $query = $tipo === 'entradas' ? Entrada::query() : Salida::query();
        if ($catalogo) {
            $query->where('catalogo', $catalogo);
        }

        $registros = $query->whereBetween('created_at', [$inicioSemana, $finSemana])->get();

        // Crear Excel
        $sheet = new Spreadsheet();
        $sheet->getProperties()
            ->setCreator("OME - Kardex System")
            ->setTitle("Reporte semanal de {$tipo}");

        $hoja = $sheet->getActiveSheet();
        $hoja->setTitle(ucfirst($tipo) . ' Semana ' . $numeroSemana);

        // Encabezado bonito
        $hoja->setCellValue('A1', 'OME - Sistema de Kardex de Insumos Médicos');
        $hoja->mergeCells('A1:F1');
        $hoja->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $hoja->getStyle('A1')->getAlignment()->setHorizontal('center');

        $hoja->setCellValue('A3', 'ID')
             ->setCellValue('B3', 'Descripción')
             ->setCellValue('C3', 'Lote')
             ->setCellValue('D3', 'Cantidad')
             ->setCellValue('E3', 'Destino')
             ->setCellValue('F3', 'Fecha');

        $hoja->getStyle('A3:F3')->getFont()->setBold(true)->setSize(12);
        $hoja->getStyle('A3:F3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $hoja->getStyle('A3:F3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('05BEE9');
        $hoja->getStyle('A3:F3')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $fila = 4;
        foreach ($registros as $r) {
            $hoja->setCellValue("A{$fila}", $r->id);
            $hoja->setCellValue("B{$fila}", $r->descripcion);
            $hoja->setCellValue("C{$fila}", $r->lote);
            $hoja->setCellValue("D{$fila}", $r->cantidad);
            $hoja->setCellValue("E{$fila}", $r->destino);
            $hoja->setCellValue("F{$fila}", Carbon::parse($r->created_at)->format('d/m/Y H:i'));
            $fila++;
        }

        foreach (range('A', 'F') as $col) {
            $hoja->getColumnDimension($col)->setAutoSize(true);
        }

        $nombreArchivo = "reporte_{$tipo}_semana_{$numeroSemana}.xlsx";
        $writer = new Xlsx($sheet);
        $temp = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer->save($temp);

        return response()->download($temp, $nombreArchivo)->deleteFileAfterSend(true);
    }

    // 📦 Descargar Inventario general completo
    public function exportarGeneral()
    {
        $registros = Kardex::orderBy('catalogo')->get();

        $sheet = new Spreadsheet();
        $sheet->getProperties()
            ->setCreator("OME - Kardex System")
            ->setTitle("Inventario General");

        $hoja = $sheet->getActiveSheet();
        $hoja->setTitle('Inventario General');

        $hoja->setCellValue('A1', 'Inventario General - OME Kardex');
        $hoja->mergeCells('A1:K1');
        $hoja->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $hoja->getStyle('A1')->getAlignment()->setHorizontal('center');

        $encabezados = ['ID', 'Código de Barras', 'Item ID', 'Descripción', 'Lote', 'Caducidad', 'Cantidad', 'Existencias', 'Destino', 'Catálogo', 'Fecha Registro'];
        $col = 'A';
        foreach ($encabezados as $titulo) {
            $hoja->setCellValue($col.'3', $titulo);
            $col++;
        }

        $hoja->getStyle('A3:K3')->getFont()->setBold(true);
        $hoja->getStyle('A3:K3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $hoja->getStyle('A3:K3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('05BEE9');

        $fila = 4;
        foreach ($registros as $r) {
            $hoja->setCellValue("A{$fila}", $r->id);
            $hoja->setCellValue("B{$fila}", $r->codigo_barras);
            $hoja->setCellValue("C{$fila}", $r->item_id);
            $hoja->setCellValue("D{$fila}", $r->descripcion);
            $hoja->setCellValue("E{$fila}", $r->lote);
            $hoja->setCellValue("F{$fila}", Carbon::parse($r->caducidad)->format('d/m/Y'));
            $hoja->setCellValue("G{$fila}", $r->cantidad);
            $hoja->setCellValue("H{$fila}", $r->existencias);
            $hoja->setCellValue("I{$fila}", $r->destino);
            $hoja->setCellValue("J{$fila}", ucfirst($r->catalogo));
            $hoja->setCellValue("K{$fila}", Carbon::parse($r->created_at)->format('d/m/Y H:i'));
            $fila++;
        }

        foreach (range('A', 'K') as $col) {
            $hoja->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($sheet);
        $temp = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer->save($temp);

        return response()->download($temp, 'Inventario_General_OME.xlsx')->deleteFileAfterSend(true);
    }
}
