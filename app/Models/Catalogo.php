<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalogo extends Model
{
    use HasFactory;

    protected $table = 'catalogos';

    protected $fillable = [
        'codigo_barras',   
        'item_id',        
        'descripcion',     
        'gtin',            
        'lote',           
        'caducidad',      
        'cantidad',        
        'destino',        
        'catalogo',        
        'existencias',     
    ];
    public function kardex()
    {
        return $this->hasOne(Kardex::class, 'codigo_barras', 'codigo_barras');
    }
    public function entradas()
    {
        return $this->hasMany(Entrada::class, 'codigo_barras', 'codigo_barras');
    }
    public function salidas()
    {
        return $this->hasMany(Salida::class, 'codigo_barras', 'codigo_barras');
    }
}
