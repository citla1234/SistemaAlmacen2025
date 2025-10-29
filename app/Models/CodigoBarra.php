<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodigoBarra extends Model
{
    use HasFactory;

    protected $table = 'codigos_barras';

    protected $fillable = [
        'codigo_barras',
        'item_id',
        'descripcion',
        'lote',
        'caducidad',
        'cantidad',
        'destino',
        'catalogo',
        'ruta_barras',
    ];

    /**
     * 🔗 Relación con Entradas
     * Cuando se escanee un código de barras, el sistema puede asociarlo
     * automáticamente con su registro de entrada.
     */
    public function entrada()
    {
        return $this->hasOne(Entrada::class, 'codigo_barras', 'codigo_barras');
    }

    /**
     * 🔗 Relación con Salidas
     */
    public function salida()
    {
        return $this->hasOne(Salida::class, 'codigo_barras', 'codigo_barras');
    }

    /**
     * 🔗 Relación con Kardex General
     */
    public function kardex()
    {
        return $this->hasMany(Kardex::class, 'codigo_barras', 'codigo_barras');
    }
}
