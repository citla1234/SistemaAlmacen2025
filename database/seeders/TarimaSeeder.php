<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tarima;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TarimaSeeder extends Seeder
{
    public function run()
    {
        $modelos = [
            [
                'producto' => 'DIANEAL AL 1.5% PD-2 SOLUCIÓN',
                'lote' => 'A25F10B',
                'caducidad' => '2027-05-01',
                'cantidad' => 576,
                'catalogo' => 'Amarilla 1.5%'
            ],
            [
                'producto' => 'DIANEAL AL 2.25% PD-2 SOLUCIÓN',
                'lote' => 'G25G11A',
                'caducidad' => '2027-07-01',
                'cantidad' => 576,
                'catalogo' => 'Verde 2.25%'
            ],
            [
                'producto' => 'DIANEAL AL 4.25% PD-2 SOLUCIÓN',
                'lote' => 'R25G13A',
                'caducidad' => '2027-06-01',
                'cantidad' => 576,
                'catalogo' => 'Roja 4.25%'
            ],
            [
                'producto' => 'EXTRANEAL ICODEXTRINA 7.5%',
                'lote' => 'M25G10B',
                'caducidad' => '2027-04-15',
                'cantidad' => 480,
                'catalogo' => 'Morada Icodextrina'
            ],
        ];

        $carpeta = public_path('qrcodes');
        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        $totalTarimas = 160; // Total de tarimas a generar
        $contador = 1;

        for ($i = 0; $i < $totalTarimas; $i++) {
            $tipo = $modelos[$i % 4]; // Alterna entre los 4 modelos

            $texto = "Tarima: {$contador}\n" .
                     "Producto: {$tipo['producto']}\n" .
                     "Lote: {$tipo['lote']}\n" .
                     "Caducidad: {$tipo['caducidad']}\n" .
                     "Cantidad: {$tipo['cantidad']}\n" .
                     "Catálogo: {$tipo['catalogo']}";

            $nombreArchivo = 'qr_tarima_' . $contador . '.svg';
            $ruta = 'qrcodes/' . $nombreArchivo;

            $svg = QrCode::format('svg')
                ->size(120)
                ->errorCorrection('H')
                ->generate($texto);

            file_put_contents(public_path($ruta), $svg);

            Tarima::create([
                'numero_tarima' => $contador,
                'producto' => $tipo['producto'],
                'lote' => $tipo['lote'],
                'caducidad' => $tipo['caducidad'],
                'cantidad' => $tipo['cantidad'],
                'catalogo' => $tipo['catalogo'],
                'estado' => 'Activa',
                'codigo_qr' => $ruta,
            ]);

            $contador++;
        }

        echo "✅ 160 tarimas generadas correctamente con sus códigos QR.\n";
    }
}
