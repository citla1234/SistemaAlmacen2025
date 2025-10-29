<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    use HasFactory;

    protected $table = 'kardex';

    protected $fillable = [
        'codigo_barras',   
        'item_id',         
        'descripcion',     
        'lote',           
        'caducidad',       
        'cantidad',        
        'existencias',     
        'destino',         
        'catalogo',        
    ];

    public function entradas()
    {
        return $this->hasMany(EntradaModel::class, 'codigo_barras', 'codigo_barras');
    }
    public function salidas()
    {
        return $this->hasMany(Salida::class, 'codigo_barras', 'codigo_barras');
    }
}
