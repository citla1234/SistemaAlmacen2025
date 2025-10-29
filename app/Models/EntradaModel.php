<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntradaModel extends Model
{
    use HasFactory;

    protected $table = 'entradas';

    protected $fillable = [
        'codigo_barras',
        'item_id',
        'descripcion',
        'lote',
        'caducidad',
        'cantidad',
        'fecha_entrada',
        'hora_entrada',
        'destino',
        'catalogo',
    ];
}
