<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoGenerado extends Model
{
    use HasFactory;

    protected $table = 'codigos_generados';

    protected $fillable = [
        'catalogo',
        'descripcion',
        'codigo',
        'lote',
        'caducidad',
        'cantidad',
        'referencia',
        'id_compra',
        'factura',
        'destino',
        'motivo',
        'contrato',
        'remision',
        'codigo_qr',
    ];
}
