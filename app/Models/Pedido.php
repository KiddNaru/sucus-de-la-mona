<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $primaryKey = 'id_pedido';

    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_usuario_responsable',
        'codigo_pedido',
        'fecha_creacion',
        'fecha_vencimiento',
        'estado',
        'total'
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
        'fecha_vencimiento' => 'datetime'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function responsable()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_responsable', 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'id_pedido', 'id_pedido');
    }

    public const ESTADOS_RESERVA = ['pendiente', 'confirmado'];

    public function estadoActual(): string
    {
        if (
            in_array($this->estado, self::ESTADOS_RESERVA, true) &&
            $this->fecha_vencimiento->lte(now())
        ) {
            return 'vencido';
        }

        return $this->estado;
    }

    public function venta()
    {
        return $this->hasOne(Venta::class, 'id_pedido', 'id_pedido');
    }
}
