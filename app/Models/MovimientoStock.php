<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MovimientoStock extends Model
{
    protected $table = 'movimientos_stock';

    protected $primaryKey = 'id_movimiento';

    public $timestamps = false;

    protected $fillable = [

        'id_producto',
        'id_usuario',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'motivo'

    ];

    public function producto(){
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function usuario(){
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
