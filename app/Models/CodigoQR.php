<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoQr extends Model
{
    use HasFactory;

    protected $table = 'codigos_qr';

    protected $fillable = [
        'codigo',
        'catalogo',
        'descripcion',
        'lote',
        'caducidad',
        'cantidad',
        'codigo_barras',
        'destino',
        'tipo_movimiento',
        'estado',
    ];
}
