<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salida extends Model
{
    use HasFactory;

    protected $table = 'salidas';

    protected $fillable = [
        'codigo_barras',
        'item_id',
        'descripcion',
        'lote',
        'caducidad',
        'cantidad',
        'fecha_salida',
        'hora_salida',
        'tipo_movimiento',
        'estado',
        'destino',
        'catalogo',
    ];
}
