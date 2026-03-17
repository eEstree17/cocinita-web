<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'folio', 'user_id', 'mesa_id', 'tipo', 'estado',
        'subtotal', 'impuesto', 'descuento', 'total',
        'notas', 'direccion_entrega', 'fecha_pedido', 'fecha_entrega',
        'metodo_pago'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_pedido' => 'datetime',
        'fecha_entrega' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($pedido) {
            $pedido->folio = 'PED-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $pedido->fecha_pedido = now();
        });
    }

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con mesa
    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    // Relación con detalles - ¡ESTA FALTA!
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    // Método para calcular totales
    public function calcularTotales()
    {
        $this->subtotal = $this->detalles->sum('subtotal');
        $this->impuesto = $this->subtotal * 0.16;
        $this->total = $this->subtotal + $this->impuesto - $this->descuento;
        $this->save();
    }
}