<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    protected $table = 'ordenes';

    protected $fillable = [
        'folio', 'user_id', 'mesa_id', 'tipo', 'estado',
        'subtotal', 'impuesto', 'descuento', 'total',
        'notas', 'direccion_entrega', 'fecha_orden', 'fecha_entrega'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_orden' => 'datetime',
        'fecha_entrega' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($orden) {
            $orden->folio = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $orden->fecha_orden = now();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class);
    }

    public function calcularTotales()
    {
        $this->subtotal = $this->detalles->sum('subtotal');
        $this->impuesto = $this->subtotal * 0.16;
        $this->total = $this->subtotal + $this->impuesto - $this->descuento;
        $this->save();
    }
}